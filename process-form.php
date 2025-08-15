<?php
// Set recipient email
$to = "namishsanjel7@gmail.com";

// Validate and sanitize POST data
$name    = htmlspecialchars(trim($_POST["name"] ?? ''));
$email   = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
$subject = htmlspecialchars(trim($_POST["subject"] ?? ''));
$message = htmlspecialchars(trim($_POST["message"] ?? ''));

// Basic validation
if (!$name || !$email || !$message) {
    echo "Please fill in all required fields.";
    exit;
}

// Compose the email
$email_subject = "New Contact Form Message: $subject";
$email_body = "You have received a new message from the contact form on your website.\n\n".
              "Name: $name\n".
              "Email: $email\n".
              "Subject: $subject\n".
              "Message:\n$message";

// Additional headers
$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";

// Send email
if (mail($to, $email_subject, $email_body, $headers)) {
    echo "Message sent successfully!";
} else {
    echo "Sorry, something went wrong. Please try again later.";
}
?>
