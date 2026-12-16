<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('student');

$studentId = $_SESSION['student_id'];

// A secret token that proves the form came from our own page
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// One-time message left by register_course.php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Current semester, and whether its registration window is open today
$semester = $pdo->query(
    "SELECT semester_id, semester_name, academic_year,
            (CURDATE() BETWEEN registration_start AND registration_end) AS is_open
     FROM semesters
     WHERE registration_start <= CURDATE()
     ORDER BY registration_start DESC
     LIMIT 1"
)->fetch();

$offerings = [];
if ($semester) {
    $stmt = $pdo->prepare(
        "SELECT o.offering_id, c.course_code, c.course_title, c.credits,
                o.section, o.class_days, o.start_time, o.end_time,
                f.faculty_name, o.capacity,
                (SELECT COUNT(*) FROM registrations r
                  WHERE r.offering_id = o.offering_id
                    AND r.status = 'registered') AS seats_taken,
                (SELECT r2.status FROM registrations r2
                  WHERE r2.offering_id = o.offering_id
                    AND r2.student_id = ?) AS my_status
         FROM course_offerings o
         JOIN courses c ON c.course_id  = o.course_id
         JOIN faculty f ON f.faculty_id = o.faculty_id
         WHERE o.semester_id = ?
         ORDER BY c.course_code, o.section"
    );
    $stmt->execute([$studentId, $semester['semester_id']]);
    $offerings = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Take Courses</title>
      <link rel="stylesheet" href="style1.css">
</head>
<body>
    <?php include __DIR__ . '/_nav.php'; ?>

    <h1>Take Courses</h1>

    <?php if ($flash): ?>
        <p style="color:<?= $flash[0] === 'success' ? 'green' : 'red' ?>;">
            <?= htmlspecialchars($flash[1]) ?>
        </p>
    <?php endif; ?>

    <?php if (!$semester): ?>
        <p>No semester is available yet.</p>
    <?php else: ?>
        <h2><?= htmlspecialchars($semester['semester_name'] . ' ' . $semester['academic_year']) ?></h2>

        <?php if (!$semester['is_open']): ?>
            <p style="color:red;">Registration is closed for this semester.</p>
        <?php endif; ?>

        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Code</th><th>Title</th><th>Credits</th><th>Section</th>
                <th>Days</th><th>Time</th><th>Faculty</th><th>Seats</th><th>Action</th>
            </tr>
            <?php foreach ($offerings as $o): ?>
                <?php
                    $seatsLeft = $o['capacity'] - $o['seats_taken'];
                    $mine      = $o['my_status'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($o['course_code']) ?></td>
                    <td><?= htmlspecialchars($o['course_title']) ?></td>
                    <td><?= (int) $o['credits'] ?></td>
                    <td><?= htmlspecialchars($o['section']) ?></td>
                    <td><?= htmlspecialchars($o['class_days']) ?></td>
                    <td><?= substr($o['start_time'], 0, 5) ?> - <?= substr($o['end_time'], 0, 5) ?></td>
                    <td><?= htmlspecialchars($o['faculty_name']) ?></td>
                    <td><?= $seatsLeft ?> / <?= (int) $o['capacity'] ?></td>
                    <td>
                        <?php if ($mine === 'registered'): ?>
                            Registered
                        <?php elseif ($mine === 'waitlisted'): ?>
                            Waitlisted
                        <?php elseif (!$semester['is_open']): ?>
                            Closed
                        <?php elseif ($seatsLeft <= 0): ?>
                            Full
                        <?php else: ?>
                            <form method="post" action="register_course.php">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                <input type="hidden" name="offering_id" value="<?= (int) $o['offering_id'] ?>">
                                <button type="submit">Register</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>