<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('includes/db.php');

// ✅ User check
if (empty($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// ✅ Cart check
if (empty($_SESSION['cart'])) {
  header("Location: cart.php");
  exit;
}

$uid = (int)$_SESSION['user']['id'];
$fullname = mysqli_real_escape_string($conn, $_POST['fullname'] ?? '');
$phone    = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
$address  = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
$pay      = $_POST['pay'] ?? 'COD';

// ================== Calculate Total ==================
$ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
$res = mysqli_query($conn,"SELECT id,price,is_new FROM products WHERE id IN ($ids)");

$total   = 0;
$has_pre = false;

while ($p = mysqli_fetch_assoc($res)) {
  $pid = (int)$p['id'];
  $qty = (int)$_SESSION['cart'][$pid]['qty'];
  $total += $qty * $p['price'];

  if (!empty($p['is_new'])) $has_pre = true;
}

$status = $has_pre ? 'Pre-Booked' : 'Pending';

// ================== Insert Order ==================
mysqli_query(
  $conn,
  "INSERT INTO orders (user_id,total_amount,status,payment_method,payment_id) 
   VALUES ($uid,$total,'$status','$pay','')"
);

$order_id = mysqli_insert_id($conn);

// ================== Insert Items ==================
foreach ($_SESSION['cart'] as $pid => $row) {
  $pid = (int)$pid;
  $qty = (int)$row['qty'];

  $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT price FROM products WHERE id=$pid"));
  $price = $p ? $p['price'] : 0;

  mysqli_query(
    $conn,
    "INSERT INTO order_items (order_id,product_id,quantity,price) 
     VALUES ($order_id,$pid,$qty,$price)"
  );

  // Optional: reduce stock
  mysqli_query($conn,"UPDATE products SET stock = stock - $qty WHERE id=$pid");
}

// ✅ Clear cart
unset($_SESSION['cart']);
if (isset($_SESSION['prebook'])) unset($_SESSION['prebook']);

// Redirect to orders
header("Location: orders.php?placed=1");
exit;
