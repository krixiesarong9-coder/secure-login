
<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

require_role('admin');

$message = '';

// Update user role
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $new_role = $_POST['role'] ?? '';

    $allowed_roles = ['admin', 'instructor', 'student'];

    if ($user_id && in_array($new_role, $allowed_roles, true)) {

        // Prevent changing your own role
        if ($user_id == $_SESSION['user_id']) {
            $message = "You cannot change your own role.";

        } else {
            $stmt = $conn->prepare(
                "UPDATE users SET role = ? WHERE id = ?"
            );

            $stmt->bind_param("si", $new_role, $user_id);

            if ($stmt->execute()) {
                $message = "User role updated successfully!";
            } else {
                $message = "Unable to update user role.";
            }

            $stmt->close();
        }
    }
}

// Get all users
$result = $conn->query(
    "SELECT id, username, email, role, created_at
     FROM users ORDER BY id ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Users</title>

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
    max-width: 1100px;
    padding: 45px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,.3);
}

h1 {
    text-align: center;
    color: #243b55;
    font-size: 36px;
}

h2 {
    text-align: center;
    color: #243b55;
    font-size: 26px;
}

p {
    font-size: 18px;
}

.message {
    color: green;
    font-weight: bold;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 17px;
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

select {
    padding: 10px;
    width: 100%;
    font-size: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 10px;
}

button {
    width: 100%;
    padding: 12px;
    background: #4776e6;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #345ac0;
}

.back {
    display: inline-block;
    margin-top: 30px;
    color: #4776e6;
    text-decoration: none;
    font-size: 18px;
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
        font-size: 27px;
    }

    table {
        font-size: 14px;
    }

    th, td {
        padding: 10px;
    }
}
</style>
</head>

<body>

<div class="container">

    <h1>Admin - Manage Users</h1>

    <p>
        Welcome,
        <?= htmlspecialchars($_SESSION['role']) ?>!
    </p>

    <?php if ($message): ?>
        <p class="message">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <h2>Registered Users</h2>

    <div class="table-wrapper">

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>

        <?php while ($user = $result->fetch_assoc()): ?>

        <tr>
            <td><?= (int)$user['id'] ?></td>

            <td>
                <?= htmlspecialchars($user['username']) ?>
            </td>

            <td>
                <?= htmlspecialchars($user['email']) ?>
            </td>

            <td>
                <?= htmlspecialchars($user['role']) ?>
            </td>

            <td>
                <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>

                <form method="POST">

                    <input type="hidden"
                           name="user_id"
                           value="<?= (int)$user['id'] ?>">

                    <select name="role" required>

                        <option value="admin"
                            <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                            Admin
                        </option>

                        <option value="instructor"
                            <?= $user['role'] === 'instructor' ? 'selected' : '' ?>>
                            Instructor
                        </option>

                        <option value="student"
                            <?= $user['role'] === 'student' ? 'selected' : '' ?>>
                            Student
                        </option>

                    </select>

                    <button type="submit">Update Role</button>

                </form>

                <?php else: ?>

                    Current Account

                <?php endif; ?>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>

    </div>

    <a href="../dashboard.php" class="back">
        Back to Dashboard
    </a>

</div>

</body>
</html>
