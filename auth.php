
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login(): void {

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    if (
        !isset($_SESSION['last_active']) ||
        time() - $_SESSION['last_active'] > 1800
    ) {
        session_unset();
        session_destroy();

        header("Location: login.php");
        exit;
    }

    $_SESSION['last_active'] = time();
}

function require_role(string ...$roles): void {

    require_login();

    if (!in_array($_SESSION['role'], $roles, true)) {
        http_response_code(403);
        exit("403 Forbidden: Access Denied.");
    }
}
?>
