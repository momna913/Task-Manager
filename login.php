<?php 
ob_start();
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $name, $hashed_password, $role);
        $stmt->fetch();

        // Debugging: Check the retrieved role
        echo "Role fetched from DB: " . $role; // Temporarily print role
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

            // Debugging: Check session variables
            echo "Session role: " . $_SESSION['role']; // Print session role

            // Redirect based on role
            if ($role == 'Admin') {
                header("Location: dashboard_admin.php");
            } elseif ($role == 'Team Leader') {
                header("Location: dashboard_leader.php");
            } elseif ($role == 'Collaborator') {
                header("Location: dashboard_user.php");
            } else {
                header("Location: login.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "User not found.";
    }

    $stmt->close();
    $conn->close();
}
?>

