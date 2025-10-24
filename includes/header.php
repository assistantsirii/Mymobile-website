<?php 
if (session_status() === PHP_SESSION_NONE) { 
  session_start(); 
}

// ✅ Always include db.php from same includes folder
include(__DIR__ . "/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MobileShop</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>
</head>
<body class="bg-gray-50 text-gray-900">
  <nav class="bg-white/90 backdrop-blur shadow-sm sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-4">
      <a href="/ecommerce/index.php" class="text-2xl font-extrabold tracking-tight text-black-500">MyMobile</a>
      <form action="/ecommerce/products.php" class="hidden md:flex flex-1">
        <input name="q" placeholder="Search mobiles..." class="w-full border rounded-full px-4 py-2" />
      </form>
      <div class="ml-auto hidden md:flex items-center gap-5">
        <a href="/ecommerce/index.php" class="hover:text-blue-600">Home</a>
        <a href="/ecommerce/products.php" class="hover:text-blue-600">Mobiles</a>
        <a href="/ecommerce/support.php" class="hover:text-blue-600">Support</a>
        <a href="/ecommerce/contact.php" class="hover:text-blue-600">Contact</a>

        <?php if (!empty($_SESSION['user'])): ?>
          <!-- Logged in user -->
          <?php
            $uid = (int)$_SESSION['user']['id'];
            $cartCount = 0;
            $res = mysqli_query($conn,"SELECT SUM(qty) as c FROM user_cart WHERE user_id=$uid");
            if ($res) { 
              $row = mysqli_fetch_assoc($res); 
              $cartCount = (int)$row['c']; 
            }
          ?>
          <a href="/ecommerce/cart.php" class="hover:text-blue-600">
            Cart
            <?php if ($cartCount > 0): ?>
              <span class="ml-1 text-xs bg-blue-600 text-white px-2 py-0.5 rounded-full align-middle">
                <?php echo $cartCount; ?>
              </span>
            <?php endif; ?>
          </a>
          <a href="/ecommerce/orders.php" class="hover:text-blue-600">Orders</a>
          <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="/ecommerce/admin/dashboard.php" class="hover:text-blue-600">Admin</a>
          <?php endif; ?>
          <a href="/ecommerce/logout.php" class="px-3 py-1 rounded-lg bg-red-500 text-white hover:bg-red-600">Logout</a>
        <?php else: ?>
          <!-- Guest user -->
          <a href="/ecommerce/login.php" class="px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Login</a>
          <a href="/ecommerce/register.php" class="px-3 py-1 rounded-lg border border-blue-600 text-blue-600 hover:bg-blue-50">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
