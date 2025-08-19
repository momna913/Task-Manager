<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group_name = mysqli_real_escape_string($conn, $_POST['group_name']);
    $members = $_POST['members']; // ye array hoga

    // Profile pic upload handling (optional)
    $profile_pic_path = null;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_pic"]["name"]);
        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);
        $profile_pic_path = $target_file;
    }

    // Group ko groups table mein insert karna
    $sql_group = "INSERT INTO groups (name, profile_pic) VALUES ('$group_name', '".($profile_pic_path ? $profile_pic_path : '')."')";
    if (mysqli_query($conn, $sql_group)) {
        $group_id = mysqli_insert_id($conn);

        // Members ko group_members table mein insert karna
        foreach ($members as $member_id) {
            $member_id = intval($member_id);
            $sql_member = "INSERT INTO group_members (group_id, user_id) VALUES ($group_id, $member_id)";
            mysqli_query($conn, $sql_member);
        }

        echo "Group created successfully!";
    } else {
        echo "Error creating group: " . mysqli_error($conn);
    }
}
?>
