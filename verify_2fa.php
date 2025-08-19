<?php
session_start();
include 'db_connect.php';
require_once 'PHPGangsta/GoogleAuthenticator.php';

$ga = new PHPGangsta_GoogleAuthenticator();
$code = $_POST['code'];
$secret = $_SESSION['2fa_secret'];

if ($ga->verifyCode($secret, $code, 2)) {
    // Store secret in DB for this user
    $stmt = $conn->prepare("UPDATE users SET twofa_secret = ? WHERE id = ?");
    $stmt->bind_param("si", $secret, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();

    echo "✅ Two-Factor Authentication enabled successfully!";
} else {
    echo "❌ Invalid code. Try again.";
}
