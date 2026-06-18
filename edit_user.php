<?php

include 'db_connect.php';

$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE id=$id";
$result = $conn->query($sql);

$row = $result->fetch_assoc();

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];

    $update = "UPDATE users
               SET name='$name',
                   email='$email',
                   phone='$phone',
                   age='$age'
               WHERE id=$id";

    if($conn->query($update) === TRUE){

        header("Location: manage_users.php");
        exit();

    }else{

        echo "Error: ".$conn->error;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">

    Name:<br>
    <input type="text" name="name"
    value="<?php echo $row['name']; ?>" required>
    <br><br>

    Email:<br>
    <input type="email" name="email"
    value="<?php echo $row['email']; ?>" required>
    <br><br>

    Phone:<br>
    <input type="text" name="phone"
    value="<?php echo $row['phone']; ?>" required>
    <br><br>

    Age:<br>
    <input type="number" name="age"
    value="<?php echo $row['age']; ?>" required>
    <br><br>

    <button type="submit" name="update">
        Update User
    </button>

</form>

</body>
</html>