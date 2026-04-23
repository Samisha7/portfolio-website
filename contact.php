<?php
// Contact Form Backend PHP Script
// This script handles form submissions and sends emails

// Set headers for CORS and JSON response
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get and sanitize form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate input
if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Email configuration with better headers
$to = 'samuelmekonnen564@gmail.com';
$subject = 'New Contact Form Submission from Portfolio - ' . $name;
$from = 'samuelmekonnen564@gmail.com';

// Simple text email for better compatibility
$emailBody = "New Contact Form Submission\n\n";
$emailBody .= "Name: " . $name . "\n";
$emailBody .= "Email: " . $email . "\n";
$emailBody .= "Message:\n" . $message . "\n\n";
$emailBody .= "Date: " . date('Y-m-d H:i:s') . "\n";
$emailBody .= "Sent from portfolio website contact form";

// Basic headers for better deliverability
$headers = "From: $name <$from>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

// Try to send email with error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$success = mail($to, $subject, $emailBody, $headers);

if ($success) {
    echo json_encode(['success' => true, 'message' => 'Message sent successfully!']);
} else {
    // Log the error for debugging
    $error = error_get_last();
    error_log("Mail sending failed: " . ($error ? $error['message'] : 'Unknown error'));
    
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Email service temporarily unavailable. Please try again later.']);
}
?>
