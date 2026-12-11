<?php
include "db.php";

if (isset($_POST['login'])) {

    $Email= $_POST['Email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        header("Location: index.php");
        exit();
    }
    else {
        echo "Invalid email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>NewsWatch - Login</title>
</head>

<body>

<h1>NewsWatch</h1>

<a href="index.php">Home</a> |
<a href="search.php">Search</a>
<br><br>

<hr>

<h2>Admin Login</h2>

<form method="POST">

    Email:
    <input type="email" name="email" required><br><br>


    Password:
    <input type="password" name="password">

    <br><br>

    <button type="submit" name="login">Login</button>
    <p>Don't have an account?
    <a href="signup.php">Signup</a>
    </p>

</form>

</body>
</html>