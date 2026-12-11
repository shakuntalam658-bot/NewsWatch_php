<?php
include "db.php";

if (isset($_POST['signup'])) {

    $username = $_POST['Email'];

    $password = $_POST['password'];

    $sql = "INSERT INTO users(username, password)
            VALUES('$username', '$password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
        
    }
    else {
        echo "Signup Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>NewsWatch - Signup</title>
</head>

<body>

<h1>NewsWatch</h1>

<a href="index.php">Home</a> 

<hr>

<h2>User Signup</h2>

<form method="POST">

    Username:
    <input type="text" name="username">

    <br><br>

    Email: <input type="email" name="email" required><br><br>

    Password:
    <input type="password" name="password">

    <br><br>

    <button type="submit" name="signup">Signup</button>
    <p>Already have an account?
    <a href="login.php">Login</a>
    </p>

</form>

</body>
</html>