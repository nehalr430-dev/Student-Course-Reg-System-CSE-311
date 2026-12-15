<?php
require_once __DIR__ . '/../config/database.php';

$errors  = [];
$success = false;

// Values to put back in the form if something goes wrong
$studentNo   = '';
$studentName = '';
$email       = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Read the form values
    $studentNo   = trim($_POST['student_no'] ?? '');
    $studentName = trim($_POST['student_name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $password    = $_POST['password'] ?? '';
    $confirm     = $_POST['confirm_password'] ?? '';

    // 2. Validate
    if ($studentNo === '' || $studentName === '' || $email === '' || $password === '') {
        $errors[] = 'All fields are required.';
    }
    if (strlen($studentNo) > 20) {
        $errors[] = 'Student number is too long.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password !== '' && strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    // 3. Save to the database only if there are no errors
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Insert into users. The role is fixed here, not taken from the form.
            $stmt = $pdo->prepare(
                "INSERT INTO users (email, password_hash, role) VALUES (?, ?, 'student')"
            );
            $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);

            // Get the user_id that MySQL just created
            $userId = $pdo->lastInsertId();

            // Insert into students, linked by user_id
            $stmt = $pdo->prepare(
                "INSERT INTO students (user_id, student_no, student_name) VALUES (?, ?, ?)"
            );
            $stmt->execute([$userId, $studentNo, $studentName]);

            $pdo->commit();
            $success = true;
            $studentNo = $studentName = $email = '';

        } catch (PDOException $e) {
            $pdo->rollBack();

            if ($e->errorInfo[1] == 1062) {
                // Duplicate entry: see which unique key was hit
                if (str_contains($e->getMessage(), 'uq_users_email')) {
                    $errors[] = 'This email is already registered.';
                } elseif (str_contains($e->getMessage(), 'uq_students_student_no')) {
                    $errors[] = 'This student number is already registered.';
                } else {
                    $errors[] = 'This account already exists.';
                }
            } else {
                $errors[] = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h1>Student Registration</h1>

    <?php if ($success): ?>
        <p style="color:green;">Account created! You can now log in.</p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="">
        <p>
            <label>Student Number<br>
            <input type="text" name="student_no" maxlength="20"
                   value="<?= htmlspecialchars($studentNo) ?>" required></label>
        </p>
        <p>
            <label>Full Name<br>
            <input type="text" name="student_name" maxlength="150"
                   value="<?= htmlspecialchars($studentName) ?>" required></label>
        </p>
        <p>
            <label>Email<br>
            <input type="email" name="email" maxlength="255"
                   value="<?= htmlspecialchars($email) ?>" required></label>
        </p>
        <p>
            <label>Password (min 8 characters)<br>
            <input type="password" name="password" required></label>
        </p>
        <p>
            <label>Confirm Password<br>
            <input type="password" name="confirm_password" required></label>
        </p>
        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Log in</a></p>
</body>
</html>