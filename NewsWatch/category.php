<?php
include "db.php";

$category = $_GET['category'];

$sql = "SELECT * FROM articles WHERE category='$category'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>NewsWatch - Category</title>
</head>

<body>

<h1>NewsWatch</h1>

<a href="index.php">Home</a> |
<a href="category.php?category=Sports">Sports</a> |
<a href="category.php?category=Technology">Technology</a> |
<a href="category.php?category=Education">Education</a> |
<a href="search.php">Search</a>

<hr>

<h2><?php echo $category; ?> Articles</h2>

<?php
while ($row = mysqli_fetch_assoc($result)) {
?>

    <h3><?php echo $row['title']; ?></h3>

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