<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>NewsWatch - Search</title>
</head>

<body>

<h1>NewsWatch</h1>

<a href="index.php">Home</a> |
<a href="category.php?category=Sports">Sports</a> |
<a href="login.php">Login</a>
<br><br>

<hr>

<h2>Search News</h2>

<form method="POST">

    <input type="text" name="search" placeholder="Enter news title">

    <button type="submit">Search</button>

</form>

<hr>

<?php

if (isset($_POST['search'])) {

    $name = $_POST['search'];

    $sql = "SELECT * FROM articles WHERE title LIKE '%$name%'";

    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<h3>" . $row['title'] . "</h3>";

        echo "<p>" . $row['content'] . "</p>";

        echo "<a href='article.php?id=" . $row['id'] . "'>Read More</a>";

        echo "<hr>";
    }
}

?>

</body>
</html>