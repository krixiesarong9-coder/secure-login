
<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

// Admin and Instructor are allowed
require_role('admin', 'instructor');

$message = '';

// Save grade
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id = filter_input(
        INPUT_POST,
        'student_id',
        FILTER_VALIDATE_INT
    );

    $subject = trim($_POST['subject'] ?? '');
    $grade = filter_input(INPUT_POST, 'grade', FILTER_VALIDATE_FLOAT);

    if (!$student_id || $subject === '' || $grade === false ||
        $grade === null || $grade < 0 || $grade > 100) {

        $message = "Please enter valid information.";

    } else {

        // Verify selected user is a student
        $check = $conn->prepare(
            "SELECT id FROM users WHERE id = ? AND role = 'student'"
        );

        $check->bind_param("i", $student_id);
        $check->execute();

        $student = $check->get_result();

        if ($student->num_rows === 0) {

            $message = "Selected account is not a student.";

        } else {

            $instructor_id = $_SESSION['user_id'];

            $stmt = $conn->prepare(
                "INSERT INTO grades
                (student_id, instructor_id, subject, grade)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "iisd",
                $student_id,
                $instructor_id,
                $subject,
                $grade
            );

            if ($stmt->execute()) {
                $message = "Grade successfully saved!";
            } else {
                $message = "Failed to save grade.";
            }

            $stmt->close();
        }

        $check->close();
    }
}

// Get registered students
$students = $conn->query(
    "SELECT id, username FROM users WHERE role = 'student'"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encode Grades</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <h1>Instructor - Encode Grades</h1>

    <p>Welcome, <?= htmlspecialchars($_SESSION['role']) ?>!</p>

    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <h2>Student Grade Form</h2>

    <form method="POST">

        <label>Select Student:</label>

        <select name="student_id" required>
            <option value="">Choose Student</option>

            <?php while ($student = $students->fetch_assoc()): ?>
                <option value="<?= (int)$student['id'] ?>">
                    <?= htmlspecialchars($student['username']) ?>
                </option>
            <?php endwhile; ?>

        </select>

        <br><br>

        <label>Subject:</label>

        <input
            type="text"
            name="subject"
            placeholder="Enter subject"
            maxlength="100"
            required
        >

        <br><br>

        <label>Grade:</label>

        <input
            type="number"
            name="grade"
            min="0"
            max="100"
            step="0.01"
            placeholder="Enter grade"
            required
        >

        <br><br>

        <button type="submit">Save Grade</button>

    </form>

    <br>

    <a href="../dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
