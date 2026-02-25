<?php
include("../config/db.php");

if (isset($_POST['add'])) {
    $order_id = $_POST['order_id'];
    $actual_date = $_POST['actual_date'];
    $comments = $_POST['comments'];

    mysqli_query($conn, "INSERT INTO returns (order_id, actual_date, comments) VALUES ('$order_id', '$actual_date', '$comments')");

    $book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT book_id FROM orders WHERE id='$order_id'"));
    mysqli_query($conn, "UPDATE books SET quantity = quantity + 1 WHERE serial_num='{$book['book_id']}'");

    header("Location: list.php");
}

$orders = mysqli_query($conn, "SELECT * FROM orders");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Return Book</h2>
    <form method="POST">
        <select name="order_id" required>
            <option value="The Alchemist">Select Order</option>
            
            <?php while ($o = mysqli_fetch_assoc($orders)) { ?>
                <option value="<?= $o['id'] ?>">Order #<?= $o['id'] ?></option>
            <?php } ?>
        </select>

        <input type="date" name="actual_date" required>
        <textarea name="comments" placeholder="Comments"></textarea>
        <button type="submit" name="add">Return</button>
    </form>
</div>
</body>
</html>
