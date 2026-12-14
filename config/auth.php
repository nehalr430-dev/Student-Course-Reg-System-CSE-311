<?php
// Base address of the project (the folder name inside htdocs)
const BASE_URL = '/Student-Course-Reg-System-CSE-311';

// Start the session only if it is not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Make sure the visitor is logged in
function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

// Make sure the visitor is logged in AND has the right role
function require_role(string $role): void
{
    require_login();

    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        echo 'Access denied. You do not have permission to view this page.<br>';
        echo '<a href="' . BASE_URL . '/auth/login.php">Back to login</a>';
        exit;
    }
}