<?php
include 'db_connect.php';

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
</head>
<body>

<h2>All Users</h2>

<a href="register.php">Add New User</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Age</th>
    <th>Action</th>
</tr>

<?php

while($row = $result->fetch_assoc()){

?>

<tr>

    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['age']; ?></td>

    <td>
        <a href="edit_user.php?id=<?php echo $row['id']; ?>">
            Edit
        </a>

        |
        <a href="delete_user.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete this user?');">
            Delete
        </a>
    </td>

</tr>

<?php
}
?>

</table>

</body>
</html>