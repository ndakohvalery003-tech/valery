<?php
include("../config/db.php");

// Fetch all students for the dropdown
$students_query = "SELECT matricule, name FROM students ORDER BY name";
$students_result = mysqli_query($conn, $students_query);

// Fetch orders with joins
$query = "SELECT orders.*, students.name AS student_name, books.name AS book_name, users.name AS user_name
          FROM orders
          JOIN students ON orders.student_id = students.matricule
          JOIN books ON orders.book_id = books.serial_num
          JOIN users ON orders.user_id = users.matricule";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h2>Borrowed Books</h2>
    
    <!-- Student Filter Section -->
    <div class="filter-section">
        <label for="student_filter">Filter by Student:</label>
        <select id="student_filter" name="student_filter">
            <option value="">-- All Students --</option>
            <?php 
            mysqli_data_seek($students_result, 0); // Reset pointer
            while ($student = mysqli_fetch_assoc($students_result)) { 
            ?>
                <option value="<?= $student['matricule'] ?>">
                    <?= htmlspecialchars($student['name']) ?>
                </option>
            <?php } ?>
        </select>
        <button onclick="filterByStudent()">Filter</button>
        <button onclick="resetFilter()">Reset</button>
    </div>

    <a href="add.php">➕ Borrow Book</a>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Book</th>
            <th>Librarian</th>
            <th>Order Date</th>
            <th>Initial Date</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr class="order-row" data-student-id="<?= $row['student_id'] ?>">
            <td><?= $row['id'] ?></td>
            <td><?= $row['student_name'] ?></td>
            <td><?= $row['book_name'] ?></td>
            <td><?= $row['user_name'] ?></td>
            <td><?= $row['order_date'] ?></td>
            <td><?= $row['initial_date'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<script>
function filterByStudent() {
    const studentId = document.getElementById('student_filter').value;
    const rows = document.querySelectorAll('.order-row');
    
    if (studentId === '') {
        // Show all rows
        rows.forEach(row => row.style.display = '');
    } else {
        // Show only matching rows
        rows.forEach(row => {
            if (row.dataset.studentId === studentId) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
}

function resetFilter() {
    document.getElementById('student_filter').value = '';
    document.querySelectorAll('.order-row').forEach(row => row.style.display = '');
}

// Optional: Auto-filter when dropdown changes
document.getElementById('student_filter').addEventListener('change', filterByStudent);
</script>

<style>
.filter-section {
    margin: 20px 0;
    padding: 15px;
    background-color: #f5f5f5;
    border-radius: 4px;
}

.filter-section label {
    margin-right: 10px;
    font-weight: bold;
}

.filter-section select {
    padding: 8px;
    margin-right: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.filter-section button {
    padding: 8px 15px;
    margin-right: 5px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.filter-section button:hover {
    background-color: #0056b3;
}
</style>
</body>
</html>