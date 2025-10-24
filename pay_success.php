<?php 
if(session_status()===PHP_SESSION_NONE){ session_start(); }
include('includes/db.php'); 

// ✅ User check
if(empty($_SESSION['user'])){ 
  header('Location: login.php'); 
  exit; 
}

$uid = (int)$_SESSION['user']['id'];

// ✅ Payment ID from Razorpay
$payment_id = isset($_GET['pid']) ? mysqli_real_escape_string($conn, $_GET['pid']) : '';

// ================== FETCH CART FROM DB ==================
$res = mysqli_query($conn,"
  SELECT p.id, p.price, p.is_new, c.qty 
  FROM user_cart c 
  JOIN products p ON p.id = c.product_id 
  WHERE c.user_id = $uid
");

$cart = [];
$total = 0;
$has_pre = false;

while($row = mysqli_fetch_assoc($res)){
  $line = $row['qty'] * $row['price'];
  $total += $line;
  if(!empty($row['is_new'])) $has_pre = true;
  $cart[] = $row;
}

if(empty($cart)){
  // No cart items
  header("Location: cart.php");
  exit;
}

$status = $has_pre ? 'Pre-Booked' : 'Completed';

// ================== INSERT ORDER ==================
mysqli_query(
  $conn, 
  "INSERT INTO orders (user_id,total_amount,status,payment_method,payment_id) 
   VALUES ($uid, $total, '$status', 'ONLINE', '$payment_id')"
);
$order_id = mysqli_insert_id($conn);

// ================== INSERT ORDER ITEMS ==================
foreach($cart as $item){
  $pid   = (int)$item['id'];
  $qty   = (int)$item['qty'];
  $price = (float)$item['price'];

  mysqli_query(
    $conn,
    "INSERT INTO order_items (order_id,product_id,quantity,price) 
     VALUES ($order_id,$pid,$qty,$price)"
  );

  // Optional: stock reduce
  mysqli_query($conn,"UPDATE products SET stock = stock - $qty WHERE id=$pid");
}

// ✅ Clear user cart in DB
mysqli_query($conn,"DELETE FROM user_cart WHERE user_id=$uid");

// Redirect to orders page
header("Location: orders.php?paid=1"); 
exit;
?>
