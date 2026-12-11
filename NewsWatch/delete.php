<?php
include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM articles WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: admin_articles.php");
    exit();
} else {
    echo "Error Deleting Article";
}

?>

<br><br>


<a href="index.php">Home</a> |
<a href="admin.php">Admin</a> |
<a href="admin_articles.php">Manage Articles</a>