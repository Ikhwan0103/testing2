<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

// Correct Dotenv instantiation
// Load environment variables if phpdotenv is available
if (file_exists(__DIR__ . '/vendor/autoload.php') && class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
} else {
    throw new \Exception("phpdotenv is not installed. Please run 'composer require vlucas/phpdotenv'.");
}
// Validate required environment variables
$requiredEnvVars = ['SMTP_HOST', 'SMTP_USERNAME', 'SMTP_PASSWORD', 'SMTP_PORT'];
foreach ($requiredEnvVars as $var) {
    if (empty($_ENV[$var])) {
        throw new \Exception("Environment variable {$var} is not set.");
    }
}
try {
    // instantiate PHPMailer and enable exceptions
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = $_ENV['SMTP_HOST'];
    $mail->SMTPAuth = true;
    $mail->Username = $_ENV['SMTP_USERNAME'];
    $mail->Password = $_ENV['SMTP_PASSWORD'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = (int) $_ENV['SMTP_PORT'];

    $mail->isHTML(true);
} catch (Exception $e) {
    // so a single catch for Exception handles all PHPMailer-related exceptions.
    throw new \Exception("Failed to configure PHPMailer: " . $e->getMessage());
}

return $mail;
