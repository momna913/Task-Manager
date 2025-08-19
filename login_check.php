<?php
session_start();

// Include database connection and other necessary files
include('db_connect.php');

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to dashboard if already logged in
    header("Location: dashboard_user.php");
    exit();
}

// Check if the login form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check user credentials
    $query = "SELECT id, name, role, password FROM users WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);  // "s" for string
    $stmt->execute();
    $result = $stmt->get_result();

    // If user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Start the session and store user data
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect to dashboard
            header("Location: dashboard_user.php");
            exit();
        } else {
            // Invalid password
            $error_message = "Incorrect username or password.";
        }
    } else {
        // User not found
        $error_message = "Incorrect username or password.";
    }
}
?>
