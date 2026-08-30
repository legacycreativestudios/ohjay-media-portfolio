<?php
/**
 * Contact / Inquiry Submission API Endpoint (/api/contact.php)
 * Handles client inquiries and persists them to data/messages.json.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

send_cors_headers();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed. Use POST.'], 405);
}

// Support both JSON body and standard POST form data
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$name = trim((string)($input['name'] ?? ''));
$email = trim((string)($input['email'] ?? ''));
$service = trim((string)($input['service'] ?? 'General Inquiry'));
$message = trim((string)($input['message'] ?? ''));

// Validate required fields
if ($name === '' || $email === '' || $message === '') {
    json_response(['error' => 'Please provide name, email, and message.'], 400);
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['error' => 'Please enter a valid email address.'], 400);
}

// Spam protection (simple honeypot field)
if (!empty($input['website_hp'])) {
    // Honeypot filled by bot: pretend success
    json_response(['success' => true, 'message' => 'Thank you for reaching out!'], 200);
}

$messages = load_json_file(MESSAGES_DATA_FILE, []);

$newMessage = [
    'id'         => 'msg_' . substr(md5(uniqid('', true)), 0, 8),
    'name'       => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
    'email'      => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
    'service'    => htmlspecialchars($service, ENT_QUOTES, 'UTF-8'),
    'message'    => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
    'ip'         => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    'created_at' => date('c'),
    'read'       => false,
];

$messages[] = $newMessage;
save_json_file(MESSAGES_DATA_FILE, $messages);

// Optional: send email to owner if configured
$recipient = getenv('CONTACT_EMAIL') ?: 'ohjaymedia@gmail.com';
$subject = "New Portfolio Inquiry from {$name} ({$service})";
$body = "Name: {$name}\nEmail: {$email}\nService: {$service}\n\nMessage:\n{$message}\n\nDate: " . date('Y-m-d H:i:s');
$headers = "From: no-reply@" . ($_SERVER['HTTP_HOST'] ?? 'ohjaymedia.com') . "\r\n" .
           "Reply-To: {$email}\r\n" .
           "X-Mailer: PHP/" . phpversion();

// Attempt silent mail if mail server is present
@mail($recipient, $subject, $body, $headers);

json_response([
    'success' => true,
    'message' => 'Thank you! Your message has been received. Favour will be in touch shortly.'
], 200);
