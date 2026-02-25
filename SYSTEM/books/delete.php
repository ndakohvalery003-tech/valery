<?php
include("../config/db.php");
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM books WHERE serial_num='$id'");
header("Location: list.php");
?>
