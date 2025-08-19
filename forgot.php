<?php
// Start the session
session_start();
// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'libs/PHPMailer/src/Exception.php';
require 'libs/PHPMailer/src/PHPMailer.php';
require 'libs/PHPMailer/src/SMTP.php';
// Database connection
$host = "localhost"; // Database host
$username = "root"; // Database username
$password = ""; // Database password
$database = "task_master"; // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get email from the form
    $email = $_POST['email'];

    // Validate email
    if (empty($email)) {
        echo "Please enter your email address.";
    } else {
        // Check if the email exists in the database
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Email exists, generate a password reset token
            $token = bin2hex(random_bytes(32)); // Generate a random token
            $expiry = date("Y-m-d H:i:s", strtotime("+1 hour")); // Token expiry time (1 hour)

            // Save the token in the database
            $sql = "UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $token, $expiry, $email);
            $stmt->execute();

            // Send password reset email
            $reset_link = "http://yourwebsite.com/reset-password.php?token=$token"; // Replace with your website URL
            $subject = "Password Reset Request";
            $message = "Click the link below to reset your password:\n\n$reset_link";
            $headers = "From: no-reply@yourwebsite.com";

          $mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Gmail SMTP server
    $mail->SMTPAuth = true;
    $mail->Username = 'yourgmail@gmail.com'; // Your Gmail email (replace it)
    $mail->Password = 'your_app_password'; // App password, not your Gmail password (explained below)
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Recipients
    $mail->setFrom('yourgmail@gmail.com', 'Task Master');
    $mail->addAddress($email); // User's email

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset Request';
    $mail->Body    = "Click the link below to reset your password:<br><a href='$reset_link'>$reset_link</a>";

    $mail->send();
    echo "A password reset link has been sent to your email.";
} catch (Exception $e) {
    echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

        } else {
            // Email does not exist
            echo "No account found with this email address.";
        }

        // Close the statement
        $stmt->close();
    }
}

// Close the database connection
$conn->close();
?>