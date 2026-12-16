<?php
require_once __DIR__ . '/../config/auth.php';
require_role('student');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
   <link rel="stylesheet" href="style1.css">
</head>
<body>
    <?php include __DIR__ . '/_nav.php'; ?>
    <h1>Student Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></p>
    <p><a href="../config/logout.php">Log out</a></p>
</body>
</html>