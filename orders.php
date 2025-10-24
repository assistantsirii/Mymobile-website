<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('includes/db.php');
include('includes/header.php');

// ✅ User check
if (empty($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$uid = (int)$_SESSION['user']['id'];

// ================== Fetch Orders ==================
$res = mysqli_query($conn, "
  SELECT * FROM orders 
  WHERE user_id = $uid 
  ORDER BY order_date DESC
");

?>
<div class="max-w-5xl mx-auto px-4 py-10">
  <h2 class="text-2xl font-bold mb-6">My Orders</h2>

  <?php if (mysqli_num_rows($res) === 0): ?>
    <div class="p-4 bg-white rounded-xl shadow">
      You don’t have any orders yet. <a href="products.php" class="underline">Shop now</a>
    </div>
  <?php else: ?>
    <div class="space-y-6">
      <?php while($o = mysqli_fetch_assoc($res)): ?>
        <?php
          $oid = (int)$o['id'];
          $items = mysqli_query($conn,"
            SELECT oi.*, p.name 
            FROM order_items oi 
            JOIN products p ON p.id = oi.product_id 
            WHERE oi.order_id = $oid
          ");
        ?>
        <div class="bg-white rounded-xl shadow p-6">
          <div class="flex justify-between items-center mb-4">
            <div>
              <div class="font-bold">Order #<?php echo $oid; ?></div>
              <div class="text-sm text-gray-600">
                <?php echo date("d M Y, h:i A", strtotime($o['order_date'])); ?>
              </div>
            </div>
            <div class="text-right">
              <div class="font-semibold text-blue-600">₹<?php echo number_format($o['total_amount'],2); ?></div>
              <div class="text-sm"><?php echo htmlspecialchars($o['status']); ?></div>
              <div class="text-xs text-gray-500">
                <?php echo htmlspecialchars($o['payment_method']); ?>
              </div>
            </div>
          </div>

          <table class="w-full text-sm">
            <thead class="bg-gray-100">
              <tr>
                <th class="p-2 text-left">Product</th>
                <th class="p-2 text-left">Qty</th>
                <th class="p-2 text-left">Price</th>
                <th class="p-2 text-left">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php while($it = mysqli_fetch_assoc($items)): ?>
                <tr class="border-t">
                  <td class="p-2"><?php echo htmlspecialchars($it['name']); ?></td>
                  <td class="p-2"><?php echo (int)$it['quantity']; ?></td>
                  <td class="p-2">₹<?php echo number_format($it['price'],2); ?></td>
                  <td class="p-2">₹<?php echo number_format($it['quantity'] * $it['price'],2); ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>
