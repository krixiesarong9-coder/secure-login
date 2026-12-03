
<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

// Only students can access this page
require_role('student');

// Get only the logged-in student's grades
$student_id = (int) $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT subject, grade, created_at
     FROM grades
     WHERE student_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Grades</title>

    <style>
    * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #141e30, #4776e6);
        padding: 30px;
    }

    .container {
        background: white;
        width: 100%;
        max-width: 1000px;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,.3);
    }

    h1 {
        text-align: center;
        color: #243b55;
        font-size: 38px;
    }

    h2 {
        text-align: center;
        color: #243b55;
        font-size: 28px;
    }

    p {
        font-size: 20px;
        color: #333;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        font-size: 19px;
    }

    th, td {
        padding: 15px;
        text-align: left;
        border: 1px solid #ccc;
    }

    th {
        background: #243b55;
        color: white;
    }

    tr:nth-child(even) {
        background: #f1f4fa;
    }

    .back {
        display: inline-block;
        margin-top: 25px;
        color: #4776e6;
        font-size: 19px;
        text-decoration: none;
        font-weight: bold;
    }

    .back:hover {
        text-decoration: underline;
    }

    @media (max-width: 600px) {
        .container {
            padding: 20px;
        }

        h1 {
            font-size: 28px;
        }

        h2 {
            font-size: 23px;
        }

        table {
            font-size: 15px;
        }

        th, td {
            padding: 10px;
        }
    }
    </style>
</head>

<body>

<div class="container">

    <h1>Student - My Grades</h1>

    <p>
        Welcome, student!
    </p>

    <h2>My Academic Records</h2>

    <div class="table-wrapper">

        <table>
            <tr>
                <th>Subject</th>
                <th>Grade</th>
                <th>Date Recorded</th>
            </tr>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($row['subject']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string)$row['grade']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['created_at']) ?>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="3">
                        No grades available yet.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

    <a href="../dashboard.php" class="back">
        Back to Dashboard
    </a>

</div>

</body>
</html>

<?php
$stmt->close();
?>
