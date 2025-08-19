?>
<?php
// Start the session
session_start();

// Unset all session variables
session_unset();

// Destroy the session
session_destroy();

// Optionally, set a flash message for successful logout
$_SESSION['message'] = "You have successfully logged out.";

// Redirect the user to the login page
header("Location: login.html"); // Or redirect to home page, if required
exit();
?>
