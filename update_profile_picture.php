<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileType = $_FILES['profile_picture']['type'];

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($fileType, $allowedTypes)) {
            $errorMessage = "Only JPG, PNG, and GIF files are allowed.";
        } else {
            $newFileName = 'profile_' . $userId . '_' . time() . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
            $uploadDir = 'profile_pictures/';
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // Save only file name in DB
                $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                $stmt->bind_param("si", $newFileName, $userId);
                if ($stmt->execute()) {
                    $_SESSION['profile_pic'] = $newFileName;
                    $successMessage = "Profile picture updated successfully!";
                } else {
                    $errorMessage = "Error updating profile picture in database.";
                }
                $stmt->close();
            } else {
                $errorMessage = "There was an error uploading the file.";
            }
        }
    } else {
        $errorMessage = "No file uploaded or there was an error with the upload.";
    }
}



$profilePicPath = (!empty($profile_pic)) ? "profile_pictures/" . $profile_pic : "profile_pictures/default.png";

// Fetch user details from the database
$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($name, $email, $role);
$stmt->fetch();
$stmt->close();

// Determine back link based on role
$backLink = '#';
if ($role === 'Admin') {
    $backLink = 'dashboard_admin.php';
} elseif ($role === 'Team Leader') {
    $backLink = 'dashboard_leader.php';
} elseif ($role === 'User') {
    $backLink = 'dashboard_user.php';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Profile Picture</title>
  <link rel="stylesheet" href="update_profile_picture.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
</head>
<body>

<div class="dashboard-container">
   <aside class="sidebar">
            <h2>Task Master</h2>
            <ul>
                <li><a href="settings.php">Back to Settings</a></li>
            </ul>
        </aside>

  <main class="main-content">
    <h1>Update Profile Picture</h1>

    <?php if (isset($successMessage)) : ?>
      <p class="success"><?php echo $successMessage; ?></p>
    <?php elseif (isset($errorMessage)) : ?>
      <p class="error"><?php echo $errorMessage; ?></p>
    <?php endif; ?>

    <form action="update_profile_picture.php" method="POST" enctype="multipart/form-data">
      <label for="profile_picture">Choose a new profile picture:</label>
      <input type="file" name="profile_picture" id="profile_picture" required>
      <button type="submit" class="btn">Update Picture</button>
    </form>

    <div class="current-profile-picture">
      <h3>Current Profile Picture</h3>
      <img src="<?php echo $profilePicPath; ?>" alt="Profile Picture" class="profile-img">
    </div>

  </main>
</div>
</body>
</html>
