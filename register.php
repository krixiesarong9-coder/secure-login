
<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($username == "" || $email == "" || $password == "") {
        $message = "Please fill in all fields.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (username, email, password_hash, role)
             VALUES (?, ?, ?, 'student')"
        );

        $stmt->bind_param("sss", $username, $email, $hash);

        if ($stmt->execute()) {
            $message = "Registration successful!";
        } else {
            $message = "Registration failed. Username may already exist.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>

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
    font-weight: bold;
    display: block;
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
    color: green;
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

    <h2>Create Account</h2>
    <p class="subtitle">Register your new account</p>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>

    </form>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <div class="link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>
