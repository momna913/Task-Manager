<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userId = $_SESSION['user_id'];
    $name = trim($_POST['name']);

    // Update user name
    $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $name, $userId);
    $stmt->execute();
    $stmt->close();

    // Handle profile picture upload
    if (!empty($_FILES["profile_pic"]["name"])) {
        $targetDir = "profile_pictures/";
        $fileName = $userId . ".jpg"; // Save as user ID.jpg
        $targetFilePath = $targetDir . $fileName;

        // Move uploaded file to profile_pictures folder
        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $targetFilePath)) {
            $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
            $stmt->bind_param("si", $fileName, $userId);
            $stmt->execute();
            $stmt->close();
        }
    }

    $conn->close();
    header("Location: profile.php");
    exit();
}
?>
