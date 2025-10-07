<?php
include 'db.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT status FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);
$new_status = ($user['status'] == 'active') ? 'inactive' : 'active';
mysqli_query($conn, "UPDATE users SET status='$new_status' WHERE id=$id");
header("Location: admin_dashboard.php");
?>
