<?php
session_start();
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if($user){
  $_SESSION['role'] = $user['role'];
  if($user['role'] == 'admin'){
    header("Location: admin_dashboard.php");
  } else {
    echo "Access denied! Only admin allowed.";
  }
} else {
  echo "Invalid login!";
}
?>
