<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('student');

// Save a message and go back to the courses page
function finish(PDO $pdo, string $type, string $message): never
{
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash'] = [$type, $message];
    header('Location: courses.php');
    exit;
}

// Do two schedules share a class day (e.g. 'ST' and 'MT' share 'T')?
function days_overlap(string $a, string $b): bool
{
    return count(array_intersect(str_split($a), str_split($b))) > 0;
}

// 1. Only accept a form submission with a valid token
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: courses.php');
    exit;
}
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    finish($pdo, 'error', 'Invalid request. Please try again.');
}

$studentId  = $_SESSION['student_id'];
$offeringId = (int) ($_POST['offering_id'] ?? 0);

try {
    $pdo->beginTransaction();

    // 2. Load and LOCK this offering so two students cannot take the last seat together
    $stmt = $pdo->prepare(
        "SELECT o.offering_id, o.course_id, o.semester_id, o.class_days,
                o.start_time, o.end_time, o.capacity, c.credits,
                (CURDATE() BETWEEN s.registration_start AND s.registration_end) AS is_open
         FROM course_offerings o
         JOIN courses c   ON c.course_id   = o.course_id
         JOIN semesters s ON s.semester_id = o.semester_id
         WHERE o.offering_id = ?
         FOR UPDATE"
    );
    $stmt->execute([$offeringId]);
    $offering = $stmt->fetch();

    if (!$offering) {
        finish($pdo, 'error', 'That course section does not exist.');
    }

    // 3. Is registration open for that semester?
    if (!$offering['is_open']) {
        finish($pdo, 'error', 'Registration is closed for this semester.');
    }

    // 4. Has the student already got a row for this offering?
    $stmt = $pdo->prepare(
        "SELECT registration_id, status FROM registrations
         WHERE student_id = ? AND offering_id = ?"
    );
    $stmt->execute([$studentId, $offeringId]);
    $existing = $stmt->fetch();

    if ($existing && $existing['status'] === 'registered') {
        finish($pdo, 'error', 'You are already registered for this section.');
    }
    if ($existing && $existing['status'] === 'waitlisted') {
        finish($pdo, 'error', 'You are already on the waitlist for this section.');
    }

    // 5. Is there a free seat?
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM registrations
         WHERE offering_id = ? AND status = 'registered'"
    );
    $stmt->execute([$offeringId]);
    if ($stmt->fetchColumn() >= $offering['capacity']) {
        finish($pdo, 'error', 'This section is full.');
    }

    // 6. Load the student's other registered courses in the same semester
    $stmt = $pdo->prepare(
        "SELECT o.course_id, o.class_days, o.start_time, o.end_time, c.credits
         FROM registrations r
         JOIN course_offerings o ON o.offering_id = r.offering_id
         JOIN courses c          ON c.course_id   = o.course_id
         WHERE r.student_id = ? AND r.status = 'registered' AND o.semester_id = ?"
    );
    $stmt->execute([$studentId, $offering['semester_id']]);
    $mine = $stmt->fetchAll();

    // 7. Credit limit
    $stmt = $pdo->prepare("SELECT max_credits FROM students WHERE student_id = ?");
    $stmt->execute([$studentId]);
    $maxCredits = (int) $stmt->fetchColumn();

    $currentCredits = 0;
    foreach ($mine as $m) {
        $currentCredits += $m['credits'];
    }
    if ($currentCredits + $offering['credits'] > $maxCredits) {
        finish($pdo, 'error', "This would exceed your credit limit of $maxCredits.");
    }

    // 8. Same course twice, or a time clash
    foreach ($mine as $m) {
        if ($m['course_id'] == $offering['course_id']) {
            finish($pdo, 'error', 'You are already registered for this course in another section.');
        }
        if (days_overlap($m['class_days'], $offering['class_days'])
            && $offering['start_time'] < $m['end_time']
            && $offering['end_time']   > $m['start_time']) {
            finish($pdo, 'error', 'This section clashes with another course in your schedule.');
        }
    }

    // 9. Everything is fine: save
    if ($existing) {
        // A dropped row exists, so re-activate it (the unique key allows only one row per student and offering)
        $stmt = $pdo->prepare(
            "UPDATE registrations
             SET status = 'registered', registration_date = NOW()
             WHERE registration_id = ?"
        );
        $stmt->execute([$existing['registration_id']]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO registrations (student_id, offering_id, status)
             VALUES (?, ?, 'registered')"
        );
        $stmt->execute([$studentId, $offeringId]);
    }

    $pdo->commit();
    finish($pdo, 'success', 'Course registered successfully.');

} catch (PDOException $e) {
    finish($pdo, 'error', 'Something went wrong. Please try again.');
}