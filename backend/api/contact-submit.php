<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed. Use POST.']);
    exit;
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? 'Website Inquiry'));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please fill in Name, Email, and Message.']);
    exit;
}

$adminEmail = 'Vashuinternational97@gmail.com';
$mailSubject = "Website Inquiry from {$name} - Vashu International Hotel";
$mailBody = "New Contact Inquiry Received:\n\n"
    . "Name   : {$name}\n"
    . "Email  : {$email}\n"
    . "Phone  : {$phone}\n"
    . "Subject: {$subject}\n\n"
    . "Message:\n{$message}\n\n"
    . "Sent at: " . date('d M Y, h:i A') . "\n";

$headers = "From: reservations@vashuinternationalhotel.com\r\n"
    . "Reply-To: {$email}\r\n"
    . "X-Mailer: PHP/" . phpversion();

@mail($adminEmail, $mailSubject, $mailBody, $headers);

echo json_encode([
    'success' => true,
    'message' => 'Thank you for reaching out to Vashu International Hotel. We have received your inquiry and will respond promptly.',
    'whatsapp_url' => "https://wa.me/919973886801?text=" . urlencode("Hello Vashu International Hotel, my name is {$name}. Inquiry: {$message}")
]);
