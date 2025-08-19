<?php
include('db_connect.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate fields
    if (
        empty($_POST['title']) || 
        empty($_POST['description']) || 
        empty($_POST['deadline']) || 
        empty($_POST['priority']) || 
        empty($_POST['assigned_to'])
    ) {
        $_SESSION['error'] = "⚠️ All fields are required!";
        header("Location: add_task.php");
        exit();
    }

    // Sanitize common inputs
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $deadline = mysqli_real_escape_string($conn, $_POST['deadline']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $assigned_by = $_SESSION['user_id'] ?? 0;  // Fallback if session not set
    $created_by = $assigned_by;

    // 🔹 Leader info fetch (for notification message)
    $leaderName = "Unknown Leader";
    $leaderEmail = "";
    $sqlLeader = "SELECT name, email FROM users WHERE id = ?";
    $stmtLeader = $conn->prepare($sqlLeader);
    if ($stmtLeader) {
        $stmtLeader->bind_param("i", $assigned_by);
        $stmtLeader->execute();
        $stmtLeader->bind_result($leaderName, $leaderEmail);
        $stmtLeader->fetch();
        $stmtLeader->close();
    }

    // Multiple assignments
    $assigned_to_list = $_POST['assigned_to']; // array of IDs

    $query = "INSERT INTO new_tasks (title, description, deadline, priority, assigned_to, assigned_by, created_by) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        $_SESSION['error'] = "❌ SQL Error: " . $conn->error;
        header("Location: add_task.php");
        exit();
    }

    $successCount = 0;

    foreach ($assigned_to_list as $assigned_to) {
        $stmt->bind_param("ssssiii", $title, $description, $deadline, $priority, $assigned_to, $assigned_by, $created_by);
        if ($stmt->execute()) {
            $successCount++;

            // ✅ Insert notification for each assigned user
            $message = "New Task Assigned: \"$title\" by $leaderName ($leaderEmail)";
            $sqlNotif = "INSERT INTO notifications (user_id, type, message, is_read) 
                         VALUES (?, 'task_assign', ?, 0)";
            $stmtNotif = $conn->prepare($sqlNotif);
            if ($stmtNotif) {
                $stmtNotif->bind_param("is", $assigned_to, $message);
                $stmtNotif->execute();
            }
        }
    }

    if ($successCount > 0) {
        $_SESSION['success'] = "✅ Task assigned to $successCount user(s)!";
    } else {
        $_SESSION['error'] = "❌ Failed to assign task.";
    }

    header("Location: tasks.php");
    exit();
}
?>
<?php
include('db_connect.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate fields
    if (
        empty($_POST['title']) || 
        empty($_POST['description']) || 
        empty($_POST['deadline']) || 
        empty($_POST['priority']) || 
        empty($_POST['assigned_to'])
    ) {
        $_SESSION['error'] = "⚠️ All fields are required!";
        header("Location: add_task.php");
        exit();
    }

    // Sanitize common inputs
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $deadline = mysqli_real_escape_string($conn, $_POST['deadline']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $assigned_by = $_SESSION['user_id'] ?? 0;  // Fallback if session not set
    $created_by = $assigned_by;

    // 🔹 Leader info fetch (for notification message)
    $leaderName = "Unknown Leader";
    $leaderEmail = "";
    $sqlLeader = "SELECT name, email FROM users WHERE id = ?";
    $stmtLeader = $conn->prepare($sqlLeader);
    if ($stmtLeader) {
        $stmtLeader->bind_param("i", $assigned_by);
        $stmtLeader->execute();
        $stmtLeader->bind_result($leaderName, $leaderEmail);
        $stmtLeader->fetch();
        $stmtLeader->close();
    }

    // Multiple assignments
    $assigned_to_list = $_POST['assigned_to']; // array of IDs

    $query = "INSERT INTO new_tasks (title, description, deadline, priority, assigned_to, assigned_by, created_by) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        $_SESSION['error'] = "❌ SQL Error: " . $conn->error;
        header("Location: add_task.php");
        exit();
    }

    $successCount = 0;

    foreach ($assigned_to_list as $assigned_to) {
        $stmt->bind_param("ssssiii", $title, $description, $deadline, $priority, $assigned_to, $assigned_by, $created_by);
        if ($stmt->execute()) {
            $successCount++;

            // ✅ Insert notification for each assigned user
            $message = "New Task Assigned: \"$title\" by $leaderName ($leaderEmail)";
            $sqlNotif = "INSERT INTO notifications (user_id, type, message, is_read) 
                         VALUES (?, 'task_assign', ?, 0)";
            $stmtNotif = $conn->prepare($sqlNotif);
            if ($stmtNotif) {
                $stmtNotif->bind_param("is", $assigned_to, $message);
                $stmtNotif->execute();
            }
        }
    }

    if ($successCount > 0) {
        $_SESSION['success'] = "✅ Task assigned to $successCount user(s)!";
    } else {
        $_SESSION['error'] = "❌ Failed to assign task.";
    }

    header("Location: tasks.php");
    exit();
}
?>
