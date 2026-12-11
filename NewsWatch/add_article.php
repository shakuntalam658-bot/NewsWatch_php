<?php
include "db.php";

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];

    $sql = "INSERT INTO articles (title, category, content)
            VALUES ('$title', '$category', '$content')";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_articles.php");
        exit();
    } else {
        echo "Error Adding Article";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Article</title>
</head>
<body>

    <h1>Add New Article</h1>

    <form method="POST">

        Title:<br>
        <input type="text" name="title" required>
        <br><br>

        Category:<br>
        <input type="text" name="category" required>
        <br><br>

        Content:<br>
        <textarea name="content" rows="8" cols="40" required></textarea>
        <br><br>

        <input type="submit" name="submit" value="Add Article">

    </form>

    <br>
    <a href="index.php">Home</a> |
    <a href="admin.php">Admin</a> |
    <a href="admin_articles.php">Manage Articles</a>
    <br><br>

</body>
</html>