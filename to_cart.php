<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
include("includes/db.php"); // <-- tamaro db connection

$id  = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
$pre = isset($_POST['pre']) ? (int)$_POST['pre'] : 0;

if ($id > 0) {
    if (isset($_SESSION['user_id'])) {
        // ================= LOGGED-IN USER =================
        $uid = (int)$_SESSION['user_id'];

        // Check if product already exists in user_cart
        $check = mysqli_query($conn, "SELECT * FROM user_cart WHERE user_id=$uid AND product_id=$id");

        if (mysqli_num_rows($check) > 0) {
            // Update qty
            mysqli_query($conn, "UPDATE user_cart SET qty = qty + $qty WHERE user_id=$uid AND product_id=$id");
        } else {
            // Insert new row
            mysqli_query($conn, "INSERT INTO user_cart(user_id, product_id, qty, prebook) VALUES($uid, $id, $qty, $pre)");
        }

        // If prebook update separately (optional safeguard)
        if ($pre) {
            mysqli_query($conn, "UPDATE user_cart SET prebook=1 WHERE user_id=$uid AND product_id=$id");
        }

    } else {
        // ================= GUEST USER (SESSION) =================
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$id] = ['qty'=>$qty];
        }
        if ($pre) {
            if (!isset($_SESSION['prebook'])) $_SESSION['prebook'] = [];
            $_SESSION['prebook'][$id] = true;
        }
    }
}

header("Location: cart.php");
exit;
?>
