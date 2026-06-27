<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

session_start();

require 'vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$response = ['success' => false, 'message' => 'Unexpected error. Please try again.'];

// Check POST input
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $messageText = htmlspecialchars(trim($_POST['message']));

    if (!$email) {
        $response['message'] = "Invalid email address.";
        echo json_encode($response);
        exit;
    }

    // Compose message to yourself
    $fullMessage = "
        <h2>New Contact Form Submission</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Subject:</strong> $subject</p>
        <p><strong>Message:</strong><br>$messageText</p>
    ";

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.hostinger.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['SMTP_USERNAME'];
        $mail->Password   = $_ENV['SMTP_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // From and To: both are YOU
        $mail->setFrom($_ENV['SMTP_USERNAME'], 'Portfolio Contact');
        $mail->addAddress($_ENV['SMTP_USERNAME']); // You receive it

        $mail->isHTML(true);
        $mail->Subject = "Portfolio Message: $subject";
        $mail->Body    = $fullMessage;

        $mail->send();

        $response['success'] = true;
        $response['message'] = "Your message has been sent. Thank you!";
    } catch (Exception $e) {
        $response['message'] = "Failed to send mail. Error: " . $mail->ErrorInfo;
    }
} else {
    $response['message'] = "Invalid request.";
}

echo json_encode($response);
