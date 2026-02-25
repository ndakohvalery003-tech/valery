<?php
include("../config/db.php");
$id = $_GET['id'];
$book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE serial_num='$id'"));

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $author = $_POST['author'];
    $quantity = $_POST['quantity'];

    mysqli_query($conn, "UPDATE books SET name='$name', author='$author', quantity='$quantity' WHERE serial_num='$id'");
    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Edit Book</h2>
    <form method="POST">
        <input type="text" value="<?= $book['serial_num'] ?>" disabled>
        <input type="text" name="name" value="<?= $book['name'] ?>" required>
        <input type="text" name="author" value="<?= $book['author'] ?>" required>
        <input type="number" name="quantity" value="<?= $book['quantity'] ?>" required>
        <button type="submit" name="update">Update</button>
    </form>
</div>
</body>
</html>
