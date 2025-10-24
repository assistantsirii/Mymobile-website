<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Clear user session
unset($_SESSION['user']);
unset($_SESSION['user_id']);

// Or clear all
$_SESSION = [];

// Destroy the session
session_destroy();

// Clear the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirect to homepage
header("Location: index.php");
exit;
?>
