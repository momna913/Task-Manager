\<?php
session_start();
require_once 'db_connect.php';
require_once __DIR__ . '/vendor/autoload.php';

use RobThree\Auth\TwoFactorAuth;

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];
$tfa = new TwoFactorAuth('Task Master');

// Fetch current 2FA status
$stmt = $conn->prepare("SELECT two_factor_enabled, secret_key FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($enabled, $secret);
$stmt->fetch();
$stmt->close();

$showSetup = false;

if (!$enabled || empty($secret)) {
    // User hasn't enabled 2FA yet
    $secret = $tfa->createSecret();

    // Save secret in DB temporarily (can be finalized after verification)
    $stmt = $conn->prepare("UPDATE users SET secret_key = ? WHERE id = ?");
    $stmt->bind_param("si", $secret, $userId);
    $stmt->execute();
    $stmt->close();

    $qrCodeImage = $tfa->getQRCodeImageAsDataUri('Task Master', $secret);
    $showSetup = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Two-Factor Authentication - Task Master</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
      padding: 30px;
    }
    .container {
      max-width: 500px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      color: #3498DB;
    }
    img.qr {
      display: block;
      margin: 20px auto;
    }
    input {
      width: 100%;
      padding: 10px;
      margin: 15px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background: #3498DB;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
    }
    .message {
      margin-top: 15px;
      font-size: 14px;
      color: green;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Two-Factor Authentication Setup</h2>

    <?php if ($enabled): ?>
      <p>Two-factor authentication is already enabled on your account.</p>
    <?php elseif ($showSetup): ?>
      <p>Scan the QR code below with your Google Authenticator app, then enter the 6-digit code.</p>
      <img src="<?php echo $qrCodeImage; ?>" class="qr" alt="QR Code">
      
      <form method="POST" action="verify_2fa.php">
        <label for="code">Enter 6-digit code</label>
        <input type="text" name="code" id="code" required>
        <button type="submit">Verify & Enable</button>
      </form>
    <?php else: ?>
      <p>Something went wrong. Please try again.</p>
    <?php endif; ?>
  </div>
</body>
</html>
