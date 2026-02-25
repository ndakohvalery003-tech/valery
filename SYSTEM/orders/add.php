<?php
include("../config/db.php");

if (isset($_POST['add'])) {
    $student = $_POST['student_id'];
    $book = $_POST['book_id'];
    $user = $_POST['user_id'];

    mysqli_query($conn, "INSERT INTO orders (student_id, book_id, user_id) VALUES ('$student', '$book', '$user')");
    mysqli_query($conn, "UPDATE books SET quantity = quantity - 1 WHERE serial_num='$book'");
    header("Location: list.php");
}

$students = mysqli_query($conn, "SELECT * FROM students");
$books = mysqli_query($conn, "SELECT * FROM books WHERE quantity > 0");
$users = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Book</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Borrow Book</h2>
    <form method="POST">
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php while ($s = mysqli_fetch_assoc($students)) { ?>
                <option value="<?= $s['matricule'] ?>"><?= $s['name'] ?></option>
            <?php } ?>
        </select>

        <select name="book_id" required>
            <option value="">Select Book</option>
            <?php while ($b = mysqli_fetch_assoc($books)) { ?>
                <option value="<?= $b['serial_num'] ?>"><?= $b['name'] ?></option>
            <?php } ?>
        </select>

        <select name="user_id" required>
            <option value="">Select Librarian</option>
            <?php while ($u = mysqli_fetch_assoc($users)) { ?>
                <option value="<?= $u['matricule'] ?>"><?= $u['name'] ?></option>
            <?php } ?>
        </select>

        <button type="submit" name="add">Borrow</button>
        
    </form>
</div>
</body>
</html>
