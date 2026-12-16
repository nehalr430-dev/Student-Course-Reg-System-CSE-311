
<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

require_role('admin');

$course = [
    'course_code' => '',
    'course_title' => '',
    'credits' => ''
];

$course_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error = '';

// Check whether we are editing an existing course
if ($course_id > 0) {
    $stmt = $pdo->prepare(
        "SELECT * FROM courses WHERE course_id = ?"
    );
    $stmt->execute([$course_id]);

    $existing = $stmt->fetch();

    if (!$existing) {
        die("Course not found.");
    }

    $course = $existing;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $course_id = (int) ($_POST['course_id'] ?? 0);

    $course_code = trim($_POST['course_code'] ?? '');
    $course_title = trim($_POST['course_title'] ?? '');
    $credits = trim($_POST['credits'] ?? '');

    // Preserve submitted values
    $course = [
        'course_code' => $course_code,
        'course_title' => $course_title,
        'credits' => $credits
    ];

    // Validate inputs
    if ($course_code === '' || $course_title === '' || $credits === '') {
        $error = "Please fill in all fields.";
    } elseif (!is_numeric($credits) || $credits <= 0) {
        $error = "Credits must be a positive number.";
    } else {

        try {

            if ($course_id > 0) {

                // Update existing course
                $stmt = $pdo->prepare(
                    "UPDATE courses
                     SET course_code = ?,
                         course_title = ?,
                         credits = ?
                     WHERE course_id = ?"
                );

                $stmt->execute([
                    $course_code,
                    $course_title,
                    $credits,
                    $course_id
                ]);

                $_SESSION['flash'] = [
                    'success',
                    'Course updated successfully!'
                ];

            } else {

                // Insert new course
                $stmt = $pdo->prepare(
                    "INSERT INTO courses
                     (course_code, course_title, credits)
                     VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $course_code,
                    $course_title,
                    $credits
                ]);

                $_SESSION['flash'] = [
                    'success',
                    'Course added successfully!'
                ];
            }

            header("Location: courses.php");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() == '23000') {
                $error = "This course code already exists.";
            } else {
                $error = "Database error. Please try again.";
            }
        }
    }
}

$is_edit = $course_id > 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= $is_edit ? 'Edit Course' : 'Add Course' ?>
    </title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include __DIR__ . '/_nav.php'; ?>

    <h1>
        <?= $is_edit ? 'Edit Course' : 'Add New Course' ?>
    </h1>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="course_id"
            value="<?= $is_edit ? (int) $course_id : 0 ?>"
        >

        <div>
            <label>Course Code</label><br>

            <input
                type="text"
                name="course_code"
                placeholder="Example: CSE311"
                value="<?= htmlspecialchars($course['course_code']) ?>"
                required
            >
        </div>

        <br>

        <div>
            <label>Course Title</label><br>

            <input
                type="text"
                name="course_title"
                placeholder="Example: Database Management System"
                value="<?= htmlspecialchars($course['course_title']) ?>"
                required
            >
        </div>

        <br>

        <div>
            <label>Credits</label><br>

            <input
                type="number"
                name="credits"
                min="1"
                step="0.5"
                placeholder="Example: 3"
                value="<?= htmlspecialchars((string) $course['credits']) ?>"
                required
            >
        </div>

        <br>

        <button type="submit">
            <?= $is_edit ? 'Update Course' : 'Add Course' ?>
        </button>

        <a href="courses.php">Cancel</a>

    </form>

</body>
</html>
