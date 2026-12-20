
<?php

session_start();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);
    exit('Method Not Allowed');

}

// Verify CSRF token
$token = (string) ($_POST['csrf_token'] ?? '');

if (
    empty($_SESSION['logout_csrf']) ||
    !hash_equals($_SESSION['logout_csrf'], $token)
) {

    http_response_code(403);
    exit('Invalid request.');

}

// Remove customer session data
unset(
    $_SESSION['customer_id'],
    $_SESSION['customer_name'],
    $_SESSION['customer_email'],
    $_SESSION['customer_logged_in'],
    $_SESSION['login_success'],
    $_SESSION['login_csrf'],
    $_SESSION['logout_csrf']
);

// Regenerate session ID
session_regenerate_id(true);

// Return to Home Page
header("Location: index.php");
exit;

?>
