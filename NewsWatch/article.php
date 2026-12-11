<?php
include "db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM articles WHERE id=$id";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>NewsWatch - Article</title>
</head>

<body>

<h1>NewsWatch</h1>

<a href="index.php">Home</a> |
<a href="category.php?category=Sports">Sports</a> |
<a href="search.php">Search</a>
<br><br>

<hr>

<?php
if ($row) {
?>

    <h2><?php echo $row['title']; ?></h2>

    <p>Category: <?php echo $row['category']; ?></p>

    <p><?php echo $row['content']; ?></p>

<?php
}
else {
    echo "Article Not Found";
}
?>

<br>

<a href="index.php">Back to Home</a>

</body>
</html>