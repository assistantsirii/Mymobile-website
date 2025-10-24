<?php include("includes/db.php"); include("includes/header.php");
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$r = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$p = mysqli_fetch_assoc($r);
if(!$p){ echo '<div class="max-w-4xl mx-auto px-4 py-12">Product not found.</div>'; include("includes/footer.php"); exit; }
?>
<div class="max-w-5xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-8" data-aos="fade-up">
  <img src="<?php echo $p['image'] ? 'assets/images/'.$p['image'] : 'https://via.placeholder.com/800x600?text=Mobile'; ?>" class="w-full rounded-2xl shadow">
  <div>
    <h1 class="text-3xl font-bold"><?php echo htmlspecialchars($p['name']); ?></h1>
    <p class="text-gray-500 mt-1"><?php echo htmlspecialchars($p['brand']); ?></p>
    <p class="text-2xl text-blue-600 font-extrabold mt-4">₹<?php echo number_format($p['price'],2); ?></p>
    <p class="mt-2 text-sm <?php echo $p['stock']>0?'text-green-600':'text-red-600'; ?>">
      <?php echo $p['stock']>0 ? "In Stock: {$p['stock']}" : "Stock Not Available"; ?>
    </p>

    <p class="mt-4 text-gray-700 whitespace-pre-line"><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>

    <?php if(!empty($p['features'])): ?>
      <div class="mt-4">
        <h3 class="font-semibold mb-2">Key Features</h3>
        <ul class="list-disc pl-6 text-gray-700">
          <?php foreach(explode("\n",$p['features']) as $f): if(trim($f)!==''): ?>
            <li><?php echo htmlspecialchars($f); ?></li>
          <?php endif; endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if($p['stock'] > 0): ?>
      <form method="POST" action="to_cart.php" class="mt-6 flex items-center gap-3">
        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
        <?php if($p['is_new']): ?><input type="hidden" name="pre" value="1"><?php endif; ?>
        <input type="number" name="qty" min="1" max="<?php echo $p['stock']; ?>" value="1" class="border rounded-lg p-2 w-24">
        <button class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
          <?php echo $p['is_new']?'Pre-Book':'Add to Cart'; ?>
        </button>
        <a href="compare_add.php?id=<?php echo $p['id']; ?>" class="px-5 py-3 rounded-xl border hover:bg-gray-50">Add to Compare</a>
      </form>
    <?php else: ?>
      <div class="mt-6">
        <span class="px-5 py-3 rounded-xl bg-red-100 text-red-600 font-semibold">Out of Stock</span>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php include("includes/footer.php"); ?>
