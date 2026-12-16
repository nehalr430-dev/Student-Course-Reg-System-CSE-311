<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('admin');

// 1. Summary numbers, in one query
$stats = $pdo->query(
    "SELECT
        (SELECT COUNT(*) FROM students)                              AS students,
        (SELECT COUNT(*) FROM courses)                               AS courses,
        (SELECT COUNT(*) FROM faculty)                               AS faculty,
        (SELECT COUNT(*) FROM course_offerings)                      AS offerings,
        (SELECT COUNT(*) FROM registrations WHERE status = 'registered') AS registrations"
)->fetch();

// 2. Every offering with seat information (your Test 3 query, extended)
$offerings = $pdo->query(
    "SELECT o.offering_id, sem.semester_name, sem.academic_year,
            c.course_code, c.course_title, o.section,
            o.class_days, o.start_time, o.end_time,
            f.faculty_name, o.capacity,
            COUNT(CASE WHEN r.status = 'registered' THEN 1 END) AS seats_taken,
            COUNT(CASE WHEN r.status = 'waitlisted' THEN 1 END) AS waitlisted
     FROM course_offerings o
     JOIN courses c     ON c.course_id     = o.course_id
     JOIN semesters sem ON sem.semester_id = o.semester_id
     JOIN faculty f     ON f.faculty_id    = o.faculty_id
     LEFT JOIN registrations r ON r.offering_id = o.offering_id
     GROUP BY o.offering_id, sem.semester_name, sem.academic_year, sem.registration_start,
              c.course_code, c.course_title, o.section, o.class_days,
              o.start_time, o.end_time, f.faculty_name, o.capacity
     ORDER BY sem.registration_start DESC, c.course_code, o.section"
)->fetchAll();

// 3. The 10 most recent registrations
$recent = $pdo->query(
    "SELECT r.registration_date, r.status,
            s.student_no, s.student_name,
            c.course_code, o.section
     FROM registrations r
     JOIN students s         ON s.student_id  = r.student_id
     JOIN course_offerings o ON o.offering_id = r.offering_id
     JOIN courses c          ON c.course_id   = o.course_id
     ORDER BY r.registration_date DESC
     LIMIT 10"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/_nav.php'; ?>

    <h1>Admin Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></p>

    <h2>Overview</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Students</th><th>Courses</th><th>Faculty</th>
            <th>Offerings</th><th>Active registrations</th>
        </tr>
        <tr>
            <td><?= (int) $stats['students'] ?></td>
            <td><?= (int) $stats['courses'] ?></td>
            <td><?= (int) $stats['faculty'] ?></td>
            <td><?= (int) $stats['offerings'] ?></td>
            <td><?= (int) $stats['registrations'] ?></td>
        </tr>
    </table>

    <h2>Course Offerings</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Semester</th><th>Code</th><th>Title</th><th>Sec</th><th>Days</th>
            <th>Time</th><th>Faculty</th><th>Capacity</th>
            <th>Taken</th><th>Available</th><th>Waitlisted</th>
        </tr>
        <?php foreach ($offerings as $o): ?>
            <tr>
                <td><?= htmlspecialchars($o['semester_name'] . ' ' . $o['academic_year']) ?></td>
                <td><?= htmlspecialchars($o['course_code']) ?></td>
                <td><?= htmlspecialchars($o['course_title']) ?></td>
                <td><?= htmlspecialchars($o['section']) ?></td>
                <td><?= htmlspecialchars($o['class_days']) ?></td>
                <td><?= substr($o['start_time'], 0, 5) ?> - <?= substr($o['end_time'], 0, 5) ?></td>
                <td><?= htmlspecialchars($o['faculty_name']) ?></td>
                <td><?= (int) $o['capacity'] ?></td>
                <td><?= (int) $o['seats_taken'] ?></td>
                <td><?= (int) $o['capacity'] - (int) $o['seats_taken'] ?></td>
                <td><?= (int) $o['waitlisted'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Recent Registrations</h2>
    <?php if (empty($recent)): ?>
        <p>No registrations yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Date</th><th>Student ID</th><th>Name</th>
                <th>Course</th><th>Section</th><th>Status</th>
            </tr>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['registration_date']) ?></td>
                    <td><?= htmlspecialchars($r['student_no']) ?></td>
                    <td><?= htmlspecialchars($r['student_name']) ?></td>
                    <td><?= htmlspecialchars($r['course_code']) ?></td>
                    <td><?= htmlspecialchars($r['section']) ?></td>
                    <td><?= htmlspecialchars($r['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>