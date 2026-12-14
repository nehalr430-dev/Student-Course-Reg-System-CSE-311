<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

// If the user is already logged in, send them to their dashboard
if (isset($_SESSION['user_id'])) {
    $target = ($_SESSION['role'] === 'admin') ? '../admin/dashboard.php' : '../student/dashboard.php';
    header('Location: ' . $target);
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        // 1. Find the user by email
        $stmt = $pdo->prepare("SELECT user_id, password_hash, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // 2. Check the password
        if ($user && password_verify($password, $user['password_hash'])) {

            // 3. Get the person's name from the matching table
            if ($user['role'] === 'student') {
                $stmt = $pdo->prepare("SELECT student_id, student_name AS name FROM students WHERE user_id = ?");
            } else {
                $stmt = $pdo->prepare("SELECT admin_id, admin_name AS name FROM admins WHERE user_id = ?");
            }
            $stmt->execute([$user['user_id']]);
            $profile = $stmt->fetch();

            // 4. Start a fresh, safe session
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $profile['name'] ?? '';
            if ($user['role'] === 'student') {
                $_SESSION['student_id'] = $profile['student_id'];
            }

            // 5. Redirect by role
            $target = ($user['role'] === 'admin') ? '../admin/dashboard.php' : '../student/dashboard.php';
            header('Location: ' . $target);
            exit;

        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if ($error !== ''): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label>Email<br>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required></label>
        </p>
        <p>
            <label>Password<br>
            <input type="password" name="password" required></label>
        </p>
        <button type="submit">Log in</button>
    </form>

    <p>New student? <a href="register.php">Register here</a></p>
</body>
</html>