<?php
header('Content-Type: application/json');
session_start();

// Optional: if you want only logged-in Admins to use the API
 if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
   echo json_encode(["error" => "Unauthorized access."]);
  exit();
 }

require_once('../db_connect.php');

// Filter by status (e.g., Completed or Pending)
$status = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT id, title, description, status, priority, deadline, created_at FROM new_tasks";
$params = [];

if ($status === 'Completed' || $status === 'Pending') {
    $sql .= " WHERE status = ?";
    $params[] = $status;
}

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param("s", $params[0]);
}

$stmt->execute();
$result = $stmt->get_result();

$tasks = [];

while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);
?>
