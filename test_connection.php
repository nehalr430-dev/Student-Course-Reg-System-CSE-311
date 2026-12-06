<?php
require_once __DIR__ . '/config/database.php';

echo "Connected successfully!<br>";

$stmt = $pdo->query("SELECT COUNT(*) AS total FROM students");
$row  = $stmt->fetch();

echo "Number of students: " . $row['total'];