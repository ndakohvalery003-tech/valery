<?php
include("../config/db.php");
$query = "SELECT returns.*, orders.book_id, orders.student_id
          FROM returns
          JOIN orders ON returns.order_id = orders.id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Returns</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Returned Books</h2>
    <a href="add.php">➕ Add Return</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Order ID</th>
            <th>Return Date</th>
            <th>Comments</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['order_id'] ?></td>
            <td><?= $row['actual_date'] ?></td>
            <td><?= $row['comments'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>

