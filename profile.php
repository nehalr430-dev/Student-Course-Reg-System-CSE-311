<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('student');

$studentId = $_SESSION['student_id'];

// 1. Profile details (students + users tables)
$stmt = $pdo->prepare(
    "SELECT s.student_no, s.student_name, s.max_credits, u.email
     FROM students s
     JOIN users u ON u.user_id = s.user_id
     WHERE s.student_id = ?"
);
$stmt->execute([$studentId]);
$student = $stmt->fetch();

// 2. Every course this student has taken, newest semester first
$stmt = $pdo->prepare(
    "SELECT sem.semester_name, sem.academic_year,
            c.course_code, c.course_title, c.credits,
            o.section, o.class_days, o.start_time, o.end_time,
            f.faculty_name, r.status
     FROM registrations r
     JOIN course_offerings o ON o.offering_id  = r.offering_id
     JOIN courses c          ON c.course_id    = o.course_id
     JOIN semesters sem      ON sem.semester_id = o.semester_id
     JOIN faculty f          ON f.faculty_id   = o.faculty_id
     WHERE r.student_id = ?
     ORDER BY sem.registration_start DESC, c.course_code"
);
$stmt->execute([$studentId]);
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile</title>
</head>
<body>
    <?php include __DIR__ . '/_nav.php'; ?>

    <h1>My Profile</h1>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th>Name</th><td><?= htmlspecialchars($student['student_name']) ?></td></tr>
        <tr><th>Student ID</th><td><?= htmlspecialchars($student['student_no']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($student['email']) ?></td></tr>
        <tr><th>Credit limit per semester</th><td><?= (int) $student['max_credits'] ?></td></tr>
    </table>

    <h2>My Courses</h2>
    <?php if (empty($courses)): ?>
        <p>You have not taken any courses yet. <a href="courses.php">Browse courses</a></p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Semester</th><th>Code</th><th>Title</th><th>Credits</th>
                <th>Section</th><th>Days</th><th>Time</th><th>Faculty</th><th>Status</th>
            </tr>
            <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['semester_name'] . ' ' . $c['academic_year']) ?></td>
                    <td><?= htmlspecialchars($c['course_code']) ?></td>
                    <td><?= htmlspecialchars($c['course_title']) ?></td>
                    <td><?= (int) $c['credits'] ?></td>
                    <td><?= htmlspecialchars($c['section']) ?></td>
                    <td><?= htmlspecialchars($c['class_days']) ?></td>
                    <td><?= substr($c['start_time'], 0, 5) ?> - <?= substr($c['end_time'], 0, 5) ?></td>
                    <td><?= htmlspecialchars($c['faculty_name']) ?></td>
                    <td><?= htmlspecialchars($c['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>