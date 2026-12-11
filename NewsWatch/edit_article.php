<?php
include "db.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];

    $sql = "UPDATE articles SET
            title='$title',
            category='$category',
            content='$content'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_articles.php");
        exit();
    } else {
        echo "Error Updating Article";
    }
}

$sql = "SELECT * FROM articles WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Article</title>
</head>
<body>

    <h1>Edit Article</h1>

    <form method="POST">

        Title:<br>
        <input type="text" name="title"
        value="<?php echo $row['title']; ?>">
        <br><br>

        Category:<br>
        <input type="text" name="category"
        value="<?php echo $row['category']; ?>">
        <br><br>

        Content:<br>
        <textarea name="content"><?php echo $row['content']; ?></textarea>
        <br><br>

        <input type="submit" name="update" value="Update Article">

    </form>

    <br>
   <a href="index.php">Home</a> |
   <a href="admin.php">Admin</a> |
   <a href="admin_articles.php">Manage Articles</a> |
   <a href="add_article.php">Add Article</a>
   <br><br>

</body>
</html>