<?php
include("../config/db.php");

if (isset($_POST['add'])) {
    $serial = $_POST['serial_num'];
    $name = $_POST['name'];
    $author = $_POST['author'];
    $isbn= $_POST['isbn'];
    $quantity = $_POST['quantity'];

    $query = "INSERT INTO books VALUES ('$serial', '$name', '$author', '$isbn', '$quantity')";
    mysqli_query($conn, $query);
    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="../books/add.css">
</head>
<body>
<div class="container">
    <h2>Add Book</h2>
    <form method="POST">
        <input type="text" name="serial_num" placeholder="Serial Number" required>
        <input type="text" name="name" placeholder="Book Name" required>
        <input type="text" name="author" placeholder="Author" required>
        <input type="text" name="isbn" placeholder="isbn" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <button type="submit" name="add">Add Book</button>
     
    </form>
</div>
<script src="add.js"></script>
</body>
</html>
