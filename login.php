
<?php
require 'db.php';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {

        // Check if account is currently locked
        if (
            !empty($user['locked_until']) &&
            strtotime($user['locked_until']) > time()
        ) {
            $message = "Invalid username or password.";

        } else {

            // Reset expired lockout
            if (!empty($user['locked_until'])) {

                $reset = $conn->prepare(
                    "UPDATE users
                     SET failed_attempts = 0,
                         locked_until = NULL
                     WHERE id = ?"
                );

                $reset->bind_param("i", $user['id']);
                $reset->execute();
                $reset->close();

                $user['failed_attempts'] = 0;
            }

            // Verify password
            if (password_verify($password, $user['password_hash'])) {

                // Reset failed attempts after successful login
                $reset = $conn->prepare(
                    "UPDATE users
                     SET failed_attempts = 0,
                         locked_until = NULL
                     WHERE id = ?"
                );

                $reset->bind_param("i", $user['id']);
                $reset->execute();
                $reset->close();

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_active'] = time();

                header("Location: dashboard.php");
                exit;

            } else {

                // Add one failed attempt.
                // Lock account on the fifth failed attempt.
                $update = $conn->prepare(
                    "UPDATE users
                     SET locked_until =
                         CASE
                             WHEN failed_attempts >= 4
                             THEN DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                             ELSE locked_until
                         END,
                         failed_attempts = failed_attempts + 1
                     WHERE id = ?"
                );

                $update->bind_param("i", $user['id']);
                $update->execute();
                $update->close();

                $message = "Invalid username or password.";
            }
        }

    } else {
        $message = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Account</title>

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
}

.container {
    background: white;
    width: 400px;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,.3);
}

h2 {
    text-align: center;
    color: #243b55;
}

.subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 30px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 7px;
}

input:focus {
    outline: none;
    border-color: #4776e6;
}

button {
    width: 100%;
    padding: 13px;
    background: #4776e6;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #3458b0;
}

.message {
    text-align: center;
    color: red;
    margin-top: 15px;
}

.link {
    text-align: center;
    margin-top: 20px;
}

a {
    color: #4776e6;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="container">

    <h2>Welcome Back!</h2>
    <p class="subtitle">Login to your account</p>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <div class="link">
        Don't have an account?
        <a href="register.php">Register</a>
    </div>

</div>

</body>
</html>
