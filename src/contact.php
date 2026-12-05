<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

header('Cache-Control: no-store, private');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
    set_flash_redirect('contact_status', 'csrf', $locale);
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';
$website = $_POST['website'] ?? '';
$name = is_string($name) ? trim($name) : '';
$email = is_string($email) ? trim($email) : '';
$message = is_string($message) ? trim($message) : '';
$website = is_string($website) ? trim($website) : '';
$nameLength = unicode_character_count($name);
$messageLength = unicode_character_count($message);

if ($website !== '') {
    set_flash_redirect('contact_status', 'spam', $locale);
}

if ($nameLength === null
    || $nameLength > 80
    || strlen($email) > 254
    || filter_var($email, FILTER_VALIDATE_EMAIL) === false
    || $messageLength === null
    || $messageLength < 1
    || $messageLength > 2000
) {
    set_flash_redirect('contact_status', 'invalid', $locale);
}

try {
    $pdo = database_connection();

    if (!rate_limit_allows($pdo, 'contact-ip', client_address_identity(), 3, 600)) {
        set_flash_redirect('contact_status', 'rate_limited', $locale);
    }

    $statement = $pdo->prepare(
        'INSERT INTO contact_messages (name, reply_email, message, created_at)
         VALUES (:name, :reply_email, :message, UTC_TIMESTAMP())'
    );
    $statement->execute([
        'name' => $name,
        'reply_email' => $email,
        'message' => $message,
    ]);

    if ($statement->rowCount() !== 1) {
        throw new RuntimeException('Contact message insert was not confirmed.');
    }

    set_flash_redirect('contact_status', 'success', $locale);
} catch (RuntimeException $error) {
    error_log('Contact message storage unavailable (' . $error->getCode() . ').');
    set_flash_redirect('contact_status', 'unavailable', $locale);
}
