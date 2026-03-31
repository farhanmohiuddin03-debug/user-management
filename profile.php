<?php
require 'autoload.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
</head>
<body>
    <h2>User Profile</h2>

    <p><strong>ID:</strong> <?= htmlspecialchars($_SESSION['user']['id']) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['user']['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars($_SESSION['user']['role']) ?></p>

    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <p>You have admin permissions.</p>
    <?php else: ?>
        <p>You have regular user permissions.</p>
    <?php endif; ?>

    <p><a href="logout.php">Logout</a></p>
    <p><a href="index.php">Home</a></p>
</body>
</html>