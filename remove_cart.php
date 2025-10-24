<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
include("includes/db.php");

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    if (!empty($_SESSION['user'])) {
        // Logged-in user → remove from DB
        $uid = (int)$_SESSION['user']['id'];
        mysqli_query($conn, "DELETE FROM user_cart WHERE user_id=$uid AND product_id=$id");
    } else {
        // Guest user → remove from session
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        if (isset($_SESSION['prebook'][$id])) {
            unset($_SESSION['prebook'][$id]);
        }
    }
}

// Redirect back to cart page
header("Location: cart.php");
exit;
?>
