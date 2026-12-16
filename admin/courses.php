<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('admin');

// One-time message from course_form.php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Every course, with the number of offerings it has
$courses = $pdo->query(
    "SELECT c.course_id, c.course_code, c.course_title, c.credits,
            COUNT(o.offering_id) AS offerings
     FROM courses c
     LEFT JOIN course_offerings o ON o.course_id = c.course_id
     GROUP BY c.course_id, c.course_code, c.course_title, c.credits
     ORDER BY c.course_code"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/_nav.php'; ?>

    <h1>Courses</h1>

    <?php if ($flash): ?>
        <p style="color:<?= $flash[0] === 'success' ? 'green' : 'red' ?>;">
            <?= htmlspecialchars($flash[1]) ?>
        </p>
    <?php endif; ?>

    <p><a href="course_form.php">+ Add new course</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Code</th><th>Title</th><th>Credits</th><th>Offerings</th><th>Action</th>
        </tr>
        <?php foreach ($courses as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['course_code']) ?></td>
                <td><?= htmlspecialchars($c['course_title']) ?></td>
                <td><?= (int) $c['credits'] ?></td>
                <td><?= (int) $c['offerings'] ?></td>
                <td><a href="course_form.php?id=<?= (int) $c['course_id'] ?>">Edit</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>