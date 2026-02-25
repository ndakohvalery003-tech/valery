<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Dashboard</title>
    <link rel="stylesheet" href="dash.css">
</head>
<body>
<div class="container">
    <!-- Header Section -->
    <header>
        <div class="header-left">
            <div class="logo">📚</div>
            <div class="header-title">
                <h1>Library Dashboard</h1>
                <p>Manage your library resources</p>
            </div>
        </div>
        <div class="header-right">
            <div class="user-info">
                <p class="user-name"><?php echo htmlspecialchars($_SESSION['user']); ?></p>
                <p class="user-role">Administrator</p>
            </div>
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?></div>
        </div>
    </header>

    <!-- Welcome Section -->
    <section class="welcome-section">
        <h1>Welcome back! 👋</h1>
        <p>Manage your library books, students, orders, and returns efficiently from this dashboard.</p>
    </section>

    <!-- Navigation Menu -->
    <nav>
        <ul>
            <li><a href="books/list.php">📖 Manage Books</a></li>
            
            <li><a href="orders/list.php">🛒 Manage Orders</a></li>
            <li><a href="returns/list.php">↩️ Manage Returns</a></li>
            <li><a href="auth/logout.php">🚪 Logout</a></li>
        </ul>
    </nav>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 RHIBMS Library Management System. All rights reserved.</p>
        <p>Designed for professional library management.</p>
    </footer>
</div>

<!-- Scripts -->
<script src="dash.js"></script>
</body>
</html>