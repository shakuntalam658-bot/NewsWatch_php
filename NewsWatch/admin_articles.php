<?php
include "db.php";

$sql = "SELECT * FROM articles";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Articles</title>
</head>
<body>

    <h1>Manage Articles</h1>

    <a href="index.php">Home</a> |
    <a href="admin.php">Admin</a> |
    <a href="add_article.php">Add Article</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Action</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>

            <td>
                <a href="edit_article.php?id=<?php echo $row['id']; ?>">Edit</a>

                <a href="delete.php?id=<?php echo $row['id']; ?>"
                onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>