<?php
session_start();
include("config/db.php");

if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $matricule = $_POST['matricule'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE matricule='$matricule' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['user'] = $matricule;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid login details!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2>Library Login</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="matricule" placeholder="Matricule" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
        
    </form>
</div>
</body>
</html>
