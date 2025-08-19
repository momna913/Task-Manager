<?php
session_start();
$_SESSION['success'] = "✅ Task approved successfully!";
header("Location: dashboard_leader.php");
exit();
?>
