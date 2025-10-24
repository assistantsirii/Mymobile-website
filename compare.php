<?php include('includes/db.php'); include('includes/header.php'); ?>
<div class="max-w-6xl mx-auto px-4 py-10" data-aos="fade-up">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Compare Phones</h2>
    <a class="text-sm text-red-600" href="compare_clear.php">Clear All</a>
  </div>
  <?php
    $ids = isset($_SESSION['compare'])? $_SESSION['compare'] : [];
    if(empty($ids)){ echo '<div class="p-4 bg-white rounded-xl shadow">No phones selected. Go to <a class="underline" href="products.php">products</a> and add to compare.</div>'; include('includes/footer.php'); exit; }
    $ids_sql = implode(',', array_map('intval', $ids));
    $rs = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids_sql)");
    $list=[]; while($p=mysqli_fetch_assoc($rs)){ $list[]=$p; }
  ?>
  <div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-gray-100"><tr>
        <th class="p-3 text-left">Feature</th>
        <?php foreach($list as $p): ?><th class="p-3 text-left"><?php echo htmlspecialchars($p['name']); ?> <a class="text-xs text-red-600" href="compare_remove.php?id=<?php echo $p['id']; ?>">(remove)</a></th><?php endforeach; ?>
      </tr></thead>
      <tbody>
        <tr class="border-t"><td class="p-3 font-semibold">Brand</td><?php foreach($list as $p): ?><td class="p-3"><?php echo htmlspecialchars($p['brand']); ?></td><?php endforeach; ?></tr>
        <tr class="border-t"><td class="p-3 font-semibold">Price</td><?php foreach($list as $p): ?><td class="p-3">₹<?php echo number_format($p['price'],2); ?></td><?php endforeach; ?></tr>
        <tr class="border-t align-top"><td class="p-3 font-semibold">Key Features</td><?php foreach($list as $p): ?><td class="p-3 whitespace-pre-line"><?php echo htmlspecialchars($p['features']); ?></td><?php endforeach; ?></tr>
      </tbody>
    </table>
  </div>
</div>
<?php include('includes/footer.php'); ?>
