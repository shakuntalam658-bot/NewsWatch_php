<?php
include "db.php";

$sql = "SELECT * FROM articles";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>NewsWatch</title>
</head>

<body>

<h1>NewsWatch</h1>

<a href="index.php">Home</a> |
<a href="search.php">Search</a> |
<a href="admin.php">Admin</a> |
<a href="logout.php">Logout</a>
<hr>

<h2>Welcome to NewsWatch</h2>

<h3>Latest News Articles</h3>

<?php
while ($row = mysqli_fetch_assoc($result)) {
?>

    <h3><?php echo $row['title']; ?></h3>

    <p>Category: <?php echo $row['category']; ?></p>

    <p><?php echo $row['content']; ?></p>

    <a href="article.php?id=<?php echo $row['id']; ?>">
        Read More
    </a>

    <hr>

<?php
}
?>

</body>
</html>