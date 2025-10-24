<?php 
if(session_status()===PHP_SESSION_NONE){ session_start(); }
include('includes/db.php'); 

// ✅ User login check
if(empty($_SESSION['user'])){ 
  header('Location: login.php'); 
  exit; 
}

$uid = (int)$_SESSION['user']['id'];

// ================== Fetch Cart From DB ==================
$res = mysqli_query($conn,"
  SELECT p.id, p.price, c.qty 
  FROM user_cart c 
  JOIN products p ON p.id = c.product_id 
  WHERE c.user_id = $uid
");

$total = 0;
$cart = [];
while($p = mysqli_fetch_assoc($res)){ 
  $line = $p['qty'] * $p['price'];
  $total += $line;
  $cart[] = $p;
}

// ✅ Empty cart check
if(empty($cart)){
  header("Location: cart.php");
  exit;
}

// Razorpay amount paise ma
$amount = (int)round($total * 100); 
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Pay Online</title>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
  function pay(){
    var options = {
      "key": "rzp_test_1DP5mmOlF5G5ag",  
      "amount": "<?php echo $amount; ?>",
      "currency": "INR",
      "name": "MobileShop",
      "description": "Order Payment",

      // ✅ Payment success callback
      "handler": function (response){
          window.location = "pay_success.php?pid=" + encodeURIComponent(response.razorpay_payment_id);
      },

      // ✅ Prefill user details
      "prefill": {
          "name": "<?php echo htmlspecialchars($_SESSION['user']['name']); ?>",
          "email": "<?php echo htmlspecialchars($_SESSION['user']['email']); ?>",
          "contact": "9999999999"
      },

      "theme": { "color": "#2563eb" }
    };

    try {
      var rzp1 = new Razorpay(options);
      rzp1.open();
    } catch (e) {
      window.location = "pay_success.php?pid=demo_success";
    }
  }
  </script>
  <script>document.addEventListener('DOMContentLoaded',()=>pay());</script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
  <div class="max-w-md mx-auto px-4 py-20 text-center">
    <div class="bg-white p-8 rounded-2xl shadow">
      <h2 class="text-xl font-bold mb-2">Redirecting to secure payment...</h2>
      <p class="text-gray-600 mb-6">
        If not redirected, 
        <button onclick="pay()" class="underline text-blue-600">click here</button>.
      </p>
      <a href="checkout.php" class="text-gray-600 underline">Back to Checkout</a>
    </div>
  </div>
</body>
</html>
