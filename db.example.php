
<?php
$conn = new mysqli("localhost", "YOUR_USERNAME", "YOUR_PASSWORD", "YOUR_DATABASE");

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>
