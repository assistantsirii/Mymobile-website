<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('includes/db.php'); 
include('includes/header.php'); 

// ✅ Fix: Check both user_id and user session
if (empty($_SESSION['user_id']) || empty($_SESSION['user'])) {
  header('Location: login.php'); 
  exit; 
}

$uid = (int)$_SESSION['user_id'];
$rows = [];
$total = 0;
$has_pre = false;

// ================== FETCH CART ==================
$res = mysqli_query($conn, "
  SELECT p.id, p.name, p.price, p.is_new, c.qty, c.prebook 
  FROM user_cart c 
  JOIN products p ON p.id = c.product_id 
  WHERE c.user_id = $uid
");

while ($p = mysqli_fetch_assoc($res)) {
  $line = $p['qty'] * $p['price'];
  $total += $line;
  if ($p['is_new'] || $p['prebook']) {
    $has_pre = true;
  }
  $rows[] = $p;
}

if (empty($rows)) {
  echo '<div class="max-w-3xl mx-auto px-4 py-10" data-aos="fade-up">';
  echo '<div class="p-4 bg-white rounded-xl shadow">Your cart is empty. <a href="products.php" class="underline">Shop now</a></div>';
  echo '</div>';
  include('includes/footer.php'); 
  exit; 
}
?>
<div class="max-w-3xl mx-auto px-4 py-10" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Checkout</h2>

  <div class="bg-white p-6 rounded-xl shadow space-y-4">
    <p>Order Total: 
      <span class="font-bold text-blue-600">₹<?php echo number_format($total,2); ?></span>
    </p>

    <?php if ($has_pre): ?>
      <div class="p-3 bg-yellow-50 text-yellow-800 rounded">
        This order contains pre-book items. Status will be <b>Pre-Booked</b> until release.
      </div>
    <?php endif; ?>

    <form method="POST" action="place_order.php" class="space-y-4">
      <div class="grid md:grid-cols-2 gap-3">
        <input name="fullname" class="border rounded p-3" placeholder="Full Name" required>
        <input name="phone" class="border rounded p-3" placeholder="Phone">
        <input name="address" class="border rounded p-3 md:col-span-2" placeholder="Address">
      </div>

      <div>
        <div class="font-semibold mb-2">Payment Method</div>
        <label class="flex items-center gap-2">
          <input type="radio" name="pay" value="COD" checked> Cash on Delivery
        </label>
        <label class="flex items-center gap-2">
          <input type="radio" name="pay" value="ONLINE"> Online (Card/UPI)
        </label>
      </div>

      <button class="w-full px-5 py-3 rounded-xl bg-green-600 text-white hover:bg-green-700">
        Continue (COD)
      </button>
    </form>

    <form method="POST" action="pay_online.php">
      <input type="hidden" name="go" value="1">
      <button class="w-full px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
        Pay Online Now
      </button>
    </form>
  </div>
</div>

<?php include('includes/footer.php'); ?>
