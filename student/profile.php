<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('student');

$studentId = $_SESSION['student_id'];

// Token for the Drop forms
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// One-time message from drop_course.php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// 1. Profile details
$stmt = $pdo->prepare(
    "SELECT s.student_no, s.student_name, s.max_credits,s.waiver_percent, u.email
     FROM students s
     JOIN users u ON u.user_id = s.user_id
     WHERE s.student_id = ?"
);
$stmt->execute([$studentId]);
$student = $stmt->fetch();

// 2. Every course this student has taken
$stmt = $pdo->prepare(
    "SELECT r.registration_id, r.status,
            (CURDATE() BETWEEN sem.registration_start AND sem.registration_end) AS is_open,
            sem.semester_name, sem.academic_year,
            c.course_code, c.course_title, c.credits,
            o.section, o.class_days, o.start_time, o.end_time,
            f.faculty_name
     FROM registrations r
     JOIN course_offerings o ON o.offering_id   = r.offering_id
     JOIN courses c          ON c.course_id     = o.course_id
     JOIN semesters sem      ON sem.semester_id = o.semester_id
     JOIN faculty f          ON f.faculty_id    = o.faculty_id
     WHERE r.student_id = ?
     AND r.status <> 'dropped'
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
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <?php include __DIR__ . '/_nav.php'; ?>

    <h1>My Profile</h1>

    <?php if ($flash): ?>
        <p style="color:<?= $flash[0] === 'success' ? 'green' : 'red' ?>;">
            <?= htmlspecialchars($flash[1]) ?>
        </p>
    <?php endif; ?>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th>Name</th><td><?= htmlspecialchars($student['student_name']) ?></td></tr>
        <tr><th>Student ID</th><td><?= htmlspecialchars($student['student_no']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($student['email']) ?></td></tr>
        <tr><th>Credit limit per semester</th><td><?= (int) $student['max_credits'] ?></td></tr>
        <tr><th>Tuition waiver</th><td><?= (int) $student['waiver_percent'] ?>%</td></tr>
    </table>

    <h2>My Courses</h2>
    <?php if (empty($courses)): ?>
        <p>You have not taken any courses yet. <a href="courses.php">Browse courses</a></p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Semester</th><th>Code</th><th>Title</th><th>Credits</th>
                <th>Section</th><th>Days</th><th>Time</th><th>Faculty</th>
                <th>Status</th><th>Action</th>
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
                    <td>
                        <?php if ($c['is_open'] && in_array($c['status'], ['registered', 'waitlisted'], true)): ?>
                            <form method="post" action="drop_course.php"
                                  onsubmit="return confirm('Drop <?= htmlspecialchars($c['course_code'], ENT_QUOTES) ?>?');">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                <input type="hidden" name="registration_id" value="<?= (int) $c['registration_id'] ?>">
                                <button type="submit">Drop</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>