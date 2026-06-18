<?php
include 'db_connect.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,phone,age,password)
            VALUES('$name','$email','$phone','$age','$password')";

    if($conn->query($sql) === TRUE){
        echo "<script>alert('User Added Successfully');</script>";
    }else{
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>Add New User</h2>

<form method="POST">

    Name:<br>
    <input type="text" name="name" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Phone:<br>
    <input type="text" name="phone" required><br><br>

    Age:<br>
    <input type="number" name="age" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="submit">
        Add User
    </button>

</form>

<br>

<a href="manage_users.php">View All Users</a>

</body>
</html>