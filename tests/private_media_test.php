<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/includes/i18n.php';
require_once __DIR__ . '/../src/includes/private_media.php';

$translations = load_translations('en');
$passed = 0;

function expect_true(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function png_chunk(string $type, string $data): string
{
    return pack('N', strlen($data))
        . $type
        . $data
        . pack('N', crc32($type . $data));
}

function one_pixel_png(): string
{
    return "\x89PNG\r\n\x1A\n"
        . png_chunk('IHDR', pack('NNCCCCC', 1, 1, 8, 2, 0, 0, 0))
        . png_chunk('IDAT', gzcompress("\x00\xFF\x00\x00"))
        . png_chunk('IEND', '');
}

function run_test(string $name, callable $test): void
{
    global $passed;

    $test();
    $passed++;
    fwrite(STDOUT, "PASS: {$name}\n");
}

function start_test_server(): array
{
    if (!function_exists('proc_open')) {
        throw new RuntimeException('proc_open is unavailable; HTTP regression check cannot run.');
    }

    $socket = stream_socket_server('tcp://127.0.0.1:0', $errorCode, $errorMessage);

    if (!is_resource($socket)) {
        throw new RuntimeException('Unable to reserve a local test port.');
    }

    $address = stream_socket_get_name($socket, false);
    fclose($socket);

    if (!is_string($address) || !preg_match('/:(\d+)$/', $address, $matches)) {
        throw new RuntimeException('Unable to determine a local test port.');
    }

    $port = (int) $matches[1];
    $root = realpath(__DIR__ . '/../src');
    $router = realpath(__DIR__ . '/../tools/dev-router.php');

    if ($root === false || $router === false) {
        throw new RuntimeException('The local test server files are unavailable.');
    }

    $pipes = [];
    $process = proc_open(
        [PHP_BINARY, '-S', '127.0.0.1:' . $port, '-t', $root, $router],
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes,
        dirname(__DIR__)
    );

    if (!is_resource($process)) {
        throw new RuntimeException('Unable to start the local test server.');
    }

    foreach ([1, 2] as $pipeIndex) {
        stream_set_blocking($pipes[$pipeIndex], false);
    }

    for ($attempt = 0; $attempt < 50; $attempt++) {
        $connection = @fsockopen('127.0.0.1', $port, $errorCode, $errorMessage, 0.1);

        if (is_resource($connection)) {
            fclose($connection);

            return [$process, $pipes, $port];
        }

        usleep(100000);
    }

    proc_terminate($process);
    proc_close($process);
    throw new RuntimeException('The local test server did not start in time.');
}

function stop_test_server($process, array $pipes): void
{
    if (is_resource($process)) {
        proc_terminate($process);
        proc_close($process);
    }

    foreach ($pipes as $pipe) {
        if (is_resource($pipe)) {
            fclose($pipe);
        }
    }
}

function request_status_and_body(string $url): array
{
    $context = stream_context_create([
        'http' => [
            'follow_location' => 0,
            'ignore_errors' => true,
            'timeout' => 3,
        ],
    ]);
    $body = @file_get_contents($url, false, $context);
    $headers = $http_response_header ?? [];
    $status = 0;

    if (isset($headers[0]) && preg_match('/\s(\d{3})\s/', $headers[0], $matches)) {
        $status = (int) $matches[1];
    }

    return [$status, is_string($body) ? $body : '', $headers];
}

$png = one_pixel_png();
$textOnlyItem = [
    'id' => 101,
    'title' => 'Text-only item',
    'body' => 'A safe note.',
    'image_mime' => null,
    'image_size' => null,
    'image_header_hex' => null,
];
$imageItem = [
    'id' => 102,
    'title' => 'Illustrated item',
    'body' => 'A safe note with an approved demo image.',
    'image_mime' => 'image/png',
    'image_size' => strlen($png),
    'image_header_hex' => strtoupper(bin2hex(substr($png, 0, 12))),
];

run_test('text-only items render without an image element', static function () use ($textOnlyItem): void {
    $markup = render_private_items([$textOnlyItem], 'en');
    expect_true(str_contains($markup, 'Text-only item'), 'The text-only item was not rendered.');
    expect_true(!str_contains($markup, '<img'), 'A text-only item rendered an image element.');

    $unsupportedItem = [
        'id' => 103,
        'image_mime' => 'image/svg+xml',
        'image_size' => 12,
        'image_header_hex' => strtoupper(bin2hex('<svg></svg>')),
    ];
    expect_true(
        render_private_item_media($unsupportedItem, 'en') === '',
        'An unsupported image type produced a media slot.'
    );
});

run_test('valid supported image data prepares a localized private-media slot', static function () use ($imageItem, $png): void {
    $markup = render_private_items([$imageItem], 'en');
    expect_true(str_contains($markup, 'data-private-media-url='), 'The supported image slot was not rendered.');
    expect_true(str_contains($markup, 'private-media.php?id=102&amp;lang=en'), 'The private-media URL was not generated safely.');
    expect_true(str_contains($markup, e(t('private.media_alt'))), 'The localized image alternative was omitted.');
    expect_true(!str_contains($markup, '<img'), 'An image was inserted before its bytes were validated by the protected endpoint.');
    expect_true(
        private_media_payload_matches_type(['image_mime' => 'image/png', 'image_data' => $png]),
        'The valid PNG payload was rejected.'
    );
});

run_test('missing, corrupt and mismatched media resolve to 404', static function () use ($png): void {
    expect_true(private_media_response_status(false) === 404, 'A missing record did not resolve to 404.');
    expect_true(
        private_media_response_status(['image_mime' => 'image/png', 'image_data' => substr($png, 0, 12)]) === 404,
        'Corrupt image bytes did not resolve to 404.'
    );
    expect_true(
        private_media_response_status(['image_mime' => 'image/jpeg', 'image_data' => $png]) === 404,
        'MIME-mismatched image bytes did not resolve to 404.'
    );
});

run_test('unauthorized direct media request redirects without returning content', static function (): void {
    [$process, $pipes, $port] = start_test_server();

    try {
        [$status, $body, $headers] = request_status_and_body(
            'http://127.0.0.1:' . $port . '/private-media.php?id=102&lang=en'
        );
        $location = implode("\n", $headers);
        expect_true($status === 303, 'Unauthenticated media request did not redirect to login.');
        expect_true(str_contains($location, 'Location: login.php?lang=en'), 'Unauthenticated request did not target the localized login route.');
        expect_true($body === '', 'Unauthenticated request returned a response body.');
    } finally {
        stop_test_server($process, $pipes);
    }
});

run_test('Secret Area item rendering remains behind its authentication guard', static function () use ($textOnlyItem, $imageItem): void {
    $source = file_get_contents(__DIR__ . '/../src/private.php');

    expect_true(is_string($source), 'The Secret Area controller could not be read.');
    $guardPosition = strpos($source, '$userId = require_authenticated_user();');
    $renderPosition = strpos($source, 'render_private_items($items, $locale)');
    expect_true(
        $guardPosition !== false && $renderPosition !== false && $guardPosition < $renderPosition,
        'The Secret Area renders item content before authorization.'
    );

    $markup = render_private_items([$textOnlyItem, $imageItem], 'en');
    expect_true(substr_count($markup, '<article class="private-item">') === 2, 'The fixture item cards were not rendered.');
    expect_true(substr_count($markup, 'data-private-media-url=') === 1, 'Only the image-bearing item should have a media slot.');
    expect_true(!str_contains($markup, '<img'), 'The route emitted image markup before the protected endpoint validated the bytes.');
    expect_true(str_contains($markup, 'Illustrated item'), 'The image-bearing demo item was omitted.');
});

run_test('database-content translation notice exists in every locale', static function (): void {
    foreach (['kk', 'ru', 'en', 'ja', 'ko'] as $locale) {
        $dictionary = load_translations($locale);
        expect_true(
            isset($dictionary['private.content_language_note']),
            'The untranslated-database-content notice is missing for ' . $locale . '.'
        );
    }
});

fwrite(STDOUT, "Completed {$passed} private-media regression tests.\n");
