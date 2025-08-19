<?php
session_start();
include 'db_connect.php';

$response = ['success' => false];

if (!isset($_SESSION['user_id'])) {
    $response['error'] = 'Unauthorized';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['group_pic']) && isset($_POST['group_id'])) {
    $groupId = intval($_POST['group_id']);
    $file = $_FILES['group_pic'];
    
    // Validate image
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        $response['error'] = 'Invalid file type';
        echo json_encode($response);
        exit;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = 'group_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $uploadDir = 'uploads/group_pics/';
    $uploadPath = $uploadDir . $newName;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        // Update DB
        $stmt = $conn->prepare("UPDATE groups SET profile_pic = ? WHERE id = ?");
        $stmt->bind_param('si', $uploadPath, $groupId);
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['new_pic_url'] = $uploadPath;
        } else {
            $response['error'] = 'DB update failed';
        }
    } else {
        $response['error'] = 'File upload failed';
    }
} else {
    $response['error'] = 'Invalid request';
}

echo json_encode($response);
