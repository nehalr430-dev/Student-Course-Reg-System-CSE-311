<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('admin');

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// One-time message after a save
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$allowed   = [0, 25, 50, 100];
$errors    = [];
$studentNo = '';
$percent   = 25;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $studentNo = trim($_POST['student_no'] ?? '');
    $percent   = (int) ($_POST['waiver_percent'] ?? -1);

    if ($studentNo === '') {
        $errors[] = 'Please enter a student ID.';
    }
    if (!in_array($percent, $allowed, true)) {
        $errors[] = 'Please choose a valid waiver percentage.';
    }

    if (empty($errors)) {
        // Find the student by the university ID
        $stmt = $pdo->prepare(
            "SELECT student_id, student_name FROM students WHERE student_no = ?"
        );
        $stmt->execute([$studentNo]);
        $student = $stmt->fetch();

        if (!$student) {
            $errors[] = 'No student found with this ID.';
        } else {
            $stmt = $pdo->prepare(
                "UPDATE students SET waiver_percent = ? WHERE student_id = ?"
            );
            $stmt->execute([$percent, $student['student_id']]);

            $message = $percent === 0
                ? 'Waiver removed for ' . $student['student_name'] . ' (' . $studentNo . ').'
                : $percent . '% waiver set for ' . $student['student_name'] . ' (' . $studentNo . ').';

            $_SESSION['flash'] = ['success', $message];
            header('Location: waivers.php');
            exit;
        }
    }
}

// All students and their current waiver, so the admin can check IDs
$students = $pdo->query(
    "SELECT student_no, student_name, waiver_percent
     FROM students
     ORDER BY waiver_percent DESC, student_name"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Waivers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/_nav.php'; ?>

    <h1>Student Waivers</h1>

    <?php if ($flash): ?>
        <p style="color:green;"><?= htmlspecialchars($flash[1]) ?></p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <h2>Give a waiver</h2>
    <form method="post" action="">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

        <p>
            <label>Student ID<br>
            <input type="text" name="student_no" maxlength="20"
                   value="<?= htmlspecialchars($studentNo) ?>" required></label>
        </p>
        <p>
            <label>Waiver<br>
            <select name="waiver_percent">
                <option value="0"   <?= $percent === 0   ? 'selected' : '' ?>>No waiver (0%)</option>
                <option value="25"  <?= $percent === 25  ? 'selected' : '' ?>>25%</option>
                <option value="50"  <?= $percent === 50  ? 'selected' : '' ?>>50%</option>
                <option value="100" <?= $percent === 100 ? 'selected' : '' ?>>100%</option>
            </select></label>
        </p>
        <button type="submit">Save waiver</button>
    </form>

    <h2>All students</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th>Student ID</th><th>Name</th><th>Waiver</th></tr>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['student_no']) ?></td>
                <td><?= htmlspecialchars($s['student_name']) ?></td>
                <td><?= (int) $s['waiver_percent'] ?>%</td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>