<?php
session_start();
header('Content-Type: application/json');
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}
$current_user_id = $_SESSION['user_id'];

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Check required POST fields
if (empty($_POST['group_name']) || empty($_POST['group_members']) || empty($_POST['group_leaders'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Sanitize and assign variables
$group_name = trim($_POST['group_name']);
$group_members = $_POST['group_members'];  // array
$group_leaders = $_POST['group_leaders'];  // array

// Ensure arrays
if (!is_array($group_members) || !is_array($group_leaders)) {
    echo json_encode(['success' => false, 'message' => 'Members and leaders must be arrays']);
    exit;
}

// Add current user to leaders and members if not already
if (!in_array($current_user_id, $group_leaders)) {
    $group_leaders[] = $current_user_id;
}
if (!in_array($current_user_id, $group_members)) {
    $group_members[] = $current_user_id;
}

// Validate IDs
foreach (array_merge($group_members, $group_leaders) as $id) {
    if (!is_numeric($id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
        exit;
    }
}

// Handle group picture upload
$profile_pic_path = 'uploads/groups/default.png';

if (isset($_FILES['group_pic']) && $_FILES['group_pic']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'uploads/groups/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    $tmp_name = $_FILES['group_pic']['tmp_name'];
    $ext = pathinfo($_FILES['group_pic']['name'], PATHINFO_EXTENSION);

    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array(strtolower($ext), $allowed_exts)) {
        echo json_encode(['success' => false, 'message' => 'Invalid image file type']);
        exit;
    }

    $new_name = uniqid('group_', true) . '.' . $ext;
    $destination = $upload_dir . $new_name;

    if (move_uploaded_file($tmp_name, $destination)) {
        $profile_pic_path = $destination;
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload group picture']);
        exit;
    }
}

// Start transaction
$conn->begin_transaction();

try {
    // Insert group
    $stmt = $conn->prepare("INSERT INTO groups (name, profile_pic) VALUES (?, ?)");
    $stmt->bind_param("ss", $group_name, $profile_pic_path);
    $stmt->execute();
    $group_id = $stmt->insert_id;
    $stmt->close();

    // Insert members
    $m_stmt = $conn->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
    foreach ($group_members as $member_id) {
        $member_id = (int)$member_id;
        $m_stmt->bind_param("ii", $group_id, $member_id);
        $m_stmt->execute();
    }
    $m_stmt->close();

    // Insert leaders
    $l_stmt = $conn->prepare("INSERT INTO group_leaders (group_id, user_id) VALUES (?, ?)");
    foreach ($group_leaders as $leader_id) {
        $leader_id = (int)$leader_id;
        $l_stmt->bind_param("ii", $group_id, $leader_id);
        $l_stmt->execute();
    }
    $l_stmt->close();

    $conn->commit();

    echo json_encode(['success' => true, 'group_id' => $group_id, 'message' => 'Group created successfully']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
