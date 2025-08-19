<?php
// Start output buffering to prevent "headers already sent" error
ob_start();

// Include database connection
include('db_connect.php');

// Initialize message variables
$success_message = '';
$error_message = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert into database
    $sql = "INSERT INTO contact_messages (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        // If insert is successful, set success message and redirect
        $success_message = "Thank you! Your message has been sent successfully.";
        
        // Send email notification to admin
        $to = "taskmaster.support@gmail.com"; // Replace with your admin email
        $email_subject = "New Contact Message from Task Master";
        $body = "You received a new contact form message:\n\n" . 
                "Name: $name\n" . 
                "Email: $email\n" . 
                "Subject: $subject\n" . 
                "Message:\n$message";
        $headers = "From: $email";
        mail($to, $email_subject, $body, $headers);

        // Redirect back to contact page with success message
        header("Location: contact.php?message=" . urlencode($success_message));
        exit;
    } else {
        // If insert fails, set error message and redirect
        $error_message = "Error: " . mysqli_error($conn);
        header("Location: contact.php?message=" . urlencode($error_message));
        exit;
    }
}

// End output buffering and flush output
ob_end_flush();
?>
