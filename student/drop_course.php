<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('student');

// Save a message and go back to the profile page
function finish(string $type, string $message): never
{
    $_SESSION['flash'] = [$type, $message];
    header('Location: profile.php');
    exit;
}

// 1. Only a valid form submission is accepted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: profile.php');
    exit;
}
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    finish('error', 'Invalid request. Please try again.');
}

$studentId      = $_SESSION['student_id'];
$registrationId = (int) ($_POST['registration_id'] ?? 0);

try {
    // 2. Find the registration, but ONLY if it belongs to this student
    $stmt = $pdo->prepare(
        "SELECT r.status,
                (CURDATE() BETWEEN sem.registration_start AND sem.registration_end) AS is_open
         FROM registrations r
         JOIN course_offerings o ON o.offering_id   = r.offering_id
         JOIN semesters sem      ON sem.semester_id = o.semester_id
         WHERE r.registration_id = ? AND r.student_id = ?"
    );
    $stmt->execute([$registrationId, $studentId]);
    $reg = $stmt->fetch();

    if (!$reg) {
        finish('error', 'Registration not found.');
    }
    if ($reg['status'] === 'dropped') {
        finish('error', 'This course is already dropped.');
    }
    if (!$reg['is_open']) {
        finish('error', 'The drop period for this semester has ended.');
    }

    // 3. Mark it as dropped (do not delete it)
   $stmt = $pdo->prepare(
        "DELETE FROM registrations
         WHERE registration_id = ? AND student_id = ?"
    );
    $stmt->execute([$registrationId, $studentId]);
    
    finish('success', 'Course dropped successfully.');

} catch (PDOException $e) {
    finish('error', 'Something went wrong. Please try again.');
}