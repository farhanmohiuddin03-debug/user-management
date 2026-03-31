<?php require 'autoload.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Management System</title>
</head>
<body>
<p>Version 2 update</p>
    <h1>User Management System</h1>

    <?php if (isset($_SESSION['user'])): ?>
        <p>Welcome, <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong></p>
        <p><a href="profile.php">View Profile</a></p>
        <p><a href="logout.php">Logout</a></p>
    <?php else: ?>
        <p><a href="register.php">Register</a></p>
        <p><a href="login.php">Login</a></p>
    <?php endif; ?>
</body>
</html>