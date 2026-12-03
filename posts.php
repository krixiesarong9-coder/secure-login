<?php
require_once __DIR__ . '/auth.php';
require_login();

require_once __DIR__ . '/db.php';

// Create a CSRF token for the delete form
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get posts
$result = $conn->query(
    "SELECT id, user_id, title, body, created_at
     FROM posts
     ORDER BY created_at DESC"
);

$current_user_id = (int) $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] ?? '') === 'admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Posts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Forum Posts</h1>

        <p>
            Logged in as:
            <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
        </p>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($post = $result->fetch_assoc()): ?>
                <div class="post">
                    <h2><?= htmlspecialchars($post['title']) ?></h2>

                    <p><?= nl2br(htmlspecialchars($post['body'])) ?></p>

                    <small>
                        Post ID: <?= (int) $post['id'] ?>
                    </small>

                    <?php
                    $is_owner = (int) $post['user_id'] === $current_user_id;
                    ?>

                    <?php if ($is_owner || $is_admin): ?>
                        <form action="delete_post.php" method="POST">
                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $post['id'] ?>"
                            >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                            >

                            <button type="submit">Delete Post</button>
                        </form>
                    <?php endif; ?>
                </div>
                <hr>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No posts found.</p>
        <?php endif; ?>

        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>