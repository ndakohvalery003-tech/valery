<?php
include("../config/db.php");
$result = mysqli_query($conn, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
    <link rel="stylesheet" href="../books/list.css">
    <script src="../assets/script.js"></script>
</head>
<body>
<div class="container">
    <h2>Books List</h2>
    <a href="add.php">➕ Add Book</a>
    <table>
        <tr>
            <th>Serial</th>
            <th>Name</th>
            <th>Author</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['serial_num'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['author'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['serial_num'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['serial_num'] ?>" onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
