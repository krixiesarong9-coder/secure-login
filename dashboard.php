
<?php
require_once 'auth.php';
require_login();
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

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
    padding: 20px;
}

.container {
    background: white;
    width: 500px;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,.3);
}

h1 {
    text-align: center;
    color: #243b55;
}

.subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 30px;
}

.info {
    background: #f1f4fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.info strong {
    color: #243b55;
}

.logout {
    display: block;
    text-align: center;
    background: #dc3545;
    color: white;
    padding: 13px;
    border-radius: 7px;
    text-decoration: none;
    margin-top: 25px;
}

.logout:hover {
    background: #b02a37;
}
</style>
</head>

<body>

<div class="container">

    <h1>Welcome!</h1>

    <p class="subtitle">
        You have successfully logged in.
    </p>

    <div class="info">
        <strong>Username:</strong>
        <?php echo htmlspecialchars($_SESSION['username']); ?>
    </div>

    <div class="info">
        <strong>User ID:</strong>
        <?php echo htmlspecialchars((string)$_SESSION['user_id']); ?>
    </div>

    <div class="info">
        <strong>Role:</strong>
        <?php echo htmlspecialchars($_SESSION['role']); ?>
    </div>

    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>
