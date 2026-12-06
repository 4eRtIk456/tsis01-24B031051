<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/private_media.php';

require_authenticated_user();

$itemId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($itemId === false || $itemId === null) {
    http_response_code(404);
    header('Cache-Control: no-store, private');
    exit;
}

try {
    $statement = database_connection()->prepare(
        'SELECT image_mime, image_data FROM demo_items WHERE id = :id LIMIT 1'
    );
    $statement->execute(['id' => $itemId]);
    $media = $statement->fetch();
} catch (RuntimeException $error) {
    error_log('Private demonstration media unavailable (' . $error->getCode() . ').');
    http_response_code(503);
    header('Cache-Control: no-store, private');
    exit;
}

if (private_media_response_status($media) !== 200) {
    http_response_code(404);
    header('Cache-Control: no-store, private');
    header('Pragma: no-cache');
    exit;
}

header('Cache-Control: no-store, private');
header('Pragma: no-cache');
header('Content-Type: ' . $media['image_mime']);
header('Content-Length: ' . strlen($media['image_data']));
header('Content-Disposition: inline');
echo $media['image_data'];
