<?php
session_start();
if($_SESSION['role'] != 'admin'){
  echo "Access Denied!";
  exit();
}

include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM users");
?>

<h2>Admin Dashboard</h2>
<table border="1">
<tr>
  <th>ID</th>
  <th>Username</th>
  <th>Email</th>
  <th>Role</th>
  <th>Status</th>
  <th>Actions</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['username']}</td>
    <td>{$row['email']}</td>
    <td>{$row['role']}</td>
    <td>{$row['status']}</td>
    <td>
      <a href='delete_user.php?id={$row['id']}'>Delete</a> |
      <a href='toggle_status.php?id={$row['id']}'>Toggle Status</a>
    </td>
  </tr>";
}
?>
</table>
