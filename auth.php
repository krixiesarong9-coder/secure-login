
<?php

// Project configuration
define('BASE_URL', '/WST2_Auth/');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function require_login(): void {

    if (empty($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "login.php");
        exit;
    }

    // Check session timeout (30 minutes)
    if (
        !isset($_SESSION['last_active']) ||
        time() - $_SESSION['last_active'] > 1800
    ) {
        session_unset();
        session_destroy();

        header("Location: " . BASE_URL . "login.php");
        exit;
    }

    // Update last activity
    $_SESSION['last_active'] = time();
}

// Check user role
function require_role(string ...$roles): void {

    // Check login first
    require_login();

    // Check if user has permission
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {

        http_response_code(403);

        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>403 - Access Denied</title>
            <link rel='stylesheet' href='" . BASE_URL . "style.css'>
        </head>

        <body>

            <div class='container'>
                <h1>403 - Access Denied</h1>

                <h2>Access Forbidden!</h2>

                <p>
                    Sorry, you do not have permission
                    to access this page.
                </p>

                <a href='" . BASE_URL . "dashboard.php'>
                    Back to Dashboard
                </a>
            </div>

        </body>
        </html>
        ";

        exit;
    }
}

?>
