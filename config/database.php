<?php
// ---- Database settings ----
$host     = 'localhost';
$dbname   = 'course_registration';
$username = 'root';
$password = '';   // XAMPP's default root password is empty

// ---- Build the connection string (DSN) ----
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// ---- PDO options ----
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// ---- Try to connect ----
try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}