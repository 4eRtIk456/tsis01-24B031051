<?php
declare(strict_types=1);

const PRIVATE_MEDIA_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

function private_media_candidate_is_supported(array $item): bool
{
    $itemId = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    $mime = $item['image_mime'] ?? null;
    $size = filter_var($item['image_size'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    $headerHex = $item['image_header_hex'] ?? null;

    if ($itemId === false
        || $itemId === null
        || !is_string($mime)
        || !in_array($mime, PRIVATE_MEDIA_TYPES, true)
        || $size === false
        || $size === null
        || !is_string($headerHex)
        || preg_match('/^(?:[a-fA-F0-9]{2})+$/', $headerHex) !== 1
    ) {
        return false;
    }

    $header = hex2bin($headerHex);

    if ($header === false) {
        return false;
    }

    return match ($mime) {
        'image/jpeg' => str_starts_with($header, "\xFF\xD8\xFF"),
        'image/png' => str_starts_with($header, "\x89PNG\r\n\x1A\n"),
        'image/webp' => strlen($header) >= 12
            && substr($header, 0, 4) === 'RIFF'
            && substr($header, 8, 4) === 'WEBP',
        default => false,
    };
}

function private_media_payload_matches_type($media): bool
{
    if (!is_array($media)
        || !is_string($media['image_mime'] ?? null)
        || !in_array($media['image_mime'], PRIVATE_MEDIA_TYPES, true)
        || !is_string($media['image_data'] ?? null)
        || $media['image_data'] === ''
        || !function_exists('getimagesizefromstring')
    ) {
        return false;
    }

    $imageInfo = @getimagesizefromstring($media['image_data']);

    return is_array($imageInfo)
        && isset($imageInfo['mime'])
        && $imageInfo['mime'] === $media['image_mime'];
}

function private_media_response_status($media): int
{
    return private_media_payload_matches_type($media) ? 200 : 404;
}

function render_private_item_media(array $item, string $locale): string
{
    if (!private_media_candidate_is_supported($item)) {
        return '';
    }

    $itemId = (string) filter_var($item['id'], FILTER_VALIDATE_INT);
    $mediaUrl = 'private-media.php?id=' . rawurlencode($itemId)
        . '&lang=' . rawurlencode(is_supported_locale($locale) ? $locale : 'en');

    return '<div class="private-item-media-slot" data-private-media-url="' . e($mediaUrl)
        . '" data-private-media-alt="' . e(t('private.media_alt'))
        . '" data-media-unavailable="' . e(t('private.media_unavailable'))
        . '" role="status" aria-live="polite"></div>';
}

function render_private_items(array $items, string $locale): string
{
    if ($items === []) {
        return '';
    }

    $markup = '<div class="private-items">';

    foreach ($items as $item) {
        $markup .= '<article class="private-item"><h2>'
            . e((string) ($item['title'] ?? ''))
            . '</h2><p>'
            . nl2br(e((string) ($item['body'] ?? '')))
            . '</p>'
            . render_private_item_media($item, $locale)
            . '</article>';
    }

    return $markup . '</div>';
}
