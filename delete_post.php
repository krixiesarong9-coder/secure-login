<?php
require_once __DIR__ . '/auth.php';
require_login();

require_once __DIR__ . '/db.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Check CSRF token
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    exit('Invalid security token.');
}

// Validate post ID
$post_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$post_id || $post_id < 1) {
    http_response_code(400);
    exit('Invalid post ID.');
}

// Check if the post exists and who owns it
$stmt = $conn->prepare("SELECT user_id FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();

$result = $stmt->get_result();
$post = $result->fetch_assoc();
$stmt->close();

if (!$post) {
    http_response_code(404);
    exit('Post not found.');
}

// Allow only the owner or an admin
$is_owner = (int) $post['user_id'] === (int) $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] ?? '') === 'admin';

if (!$is_owner && !$is_admin) {
    http_response_code(403);
    exit('You do not have permission to delete this post.');
}

// Delete using a prepared statement
$stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$stmt->close();

header("Location: posts.php");
exit;
?>