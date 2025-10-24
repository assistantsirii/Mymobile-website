<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('includes/db.php');
include('includes/header.php');

if (empty($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$uid = (int)$_SESSION['user']['id'];
$rows = [];
$total = 0;

$res = mysqli_query($conn, "
  SELECT p.id, p.name, p.price, c.qty 
  FROM user_cart c 
  JOIN products p ON p.id = c.product_id 
  WHERE c.user_id = $uid
");

while ($p = mysqli_fetch_assoc($res)) {
  $line = $p['qty'] * $p['price'];
  $total += $line;
  $rows[] = $p;
}
?>
<div class="max-w-4xl mx-auto px-4 py-10" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Your Cart</h2>

  <?php if(empty($rows)): ?>
    <div class="p-4 bg-white rounded-xl shadow">
      Your cart is empty. <a href="products.php" class="underline">Shop now</a>
    </div>
  <?php else: ?>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
      <table class="min-w-full">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-3 text-left">Product</th>
            <th class="p-3 text-left">Price</th>
            <th class="p-3 text-left">Qty</th>
            <th class="p-3 text-left">Total</th>
            <th class="p-3 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($rows as $r): ?>
          <tr class="border-t">
            <td class="p-3"><?php echo htmlspecialchars($r['name']); ?></td>
            <td class="p-3">₹<?php echo number_format($r['price'],2); ?></td>
            <td class="p-3"><?php echo (int)$r['qty']; ?></td>
            <td class="p-3">₹<?php echo number_format($r['qty']*$r['price'],2); ?></td>
            <td class="p-3">
              <a href="remove_cart.php?id=<?php echo (int)$r['id']; ?>" 
                 class="text-red-600 hover:underline"
                 onclick="return confirm('Remove this item from cart?')">
                 Remove
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="text-right font-semibold mt-4">
      Grand Total: ₹<?php echo number_format($total,2); ?>
    </div>

    <div class="mt-6 flex justify-end gap-3">
      <a href="products.php" class="px-5 py-3 rounded-xl bg-gray-200 hover:bg-gray-300">Continue Shopping</a>
      <a href="checkout.php" class="px-5 py-3 rounded-xl bg-green-600 text-white hover:bg-green-700">Proceed to Checkout</a>
    </div>
  <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>
