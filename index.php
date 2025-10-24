<?php 
include("includes/db.php"); 
include("includes/header.php"); 
?>
<section class="bg-gradient-to-r from-blue-50 to-indigo-50" data-aos="fade-up">
  <div class="max-w-6xl mx-auto px-4 py-16 grid md:grid-cols-2 gap-10 items-center">
    <div>
      <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
        Find your next <span class="text-blue-600">smartphone</span>
      </h1>
      <p class="mt-4 text-gray-600 text-lg">
        Latest mobiles at the best prices. Fast checkout. Trusted by thousands.
      </p>
      <div class="mt-6 flex gap-3">
        <a href="products.php" 
           class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
           Shop Mobiles
        </a>
      </div>
    </div>
    <div class="rounded-3xl shadow-lg bg-white p-6">
      <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=1200&auto=format&fit=crop" 
           alt="Phones" 
           class="rounded-2xl w-full object-cover">
    </div>
  </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-6" data-aos="fade-up">
  <div class="flex flex-wrap gap-3">
    <?php 
    $brands = ['Apple','Samsung','OnePlus','Xiaomi','Google','Realme','iQOO','Vivo','Oppo']; 
    foreach($brands as $b): ?>
      <a href="products.php?brand=<?php echo urlencode($b); ?>" 
         class="px-4 py-2 rounded-full bg-white shadow hover:shadow-md transition">
         <?php echo $b; ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10" data-aos="fade-up">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">🚀 New Phones (Pre-Book)</h2>
    <a class="text-blue-600 hover:underline" href="products.php?new=1">View all</a>
  </div>
  <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
    <?php 
    $q=mysqli_query($conn,"SELECT * FROM products WHERE is_new=1 ORDER BY id DESC LIMIT 6"); 
    while($p=mysqli_fetch_assoc($q)): ?>
      <div class="bg-white rounded-xl shadow hover:shadow-md transition" data-aos="zoom-in">
        <div class="w-full h-56 sm:h-60 md:h-64 bg-gray-50 flex items-center justify-center rounded-t-xl overflow-hidden">
          <img src="<?php echo $p['image'] ? 'assets/images/'.$p['image'] : 'https://via.placeholder.com/600x400?text=Mobile'; ?>" 
               alt="<?php echo htmlspecialchars($p['name']); ?>" 
               class="max-h-full max-w-full object-contain transition-transform duration-200 hover:scale-105">
        </div>
        <div class="p-4">
          <h3 class="font-semibold truncate"><?php echo htmlspecialchars($p['name']); ?></h3>
          <p class="text-sm text-gray-500"><?php echo htmlspecialchars($p['brand']); ?></p>
          <p class="text-blue-600 font-bold mt-1">₹<?php echo number_format($p['price'],2); ?></p>
          <form method="POST" action="to_cart.php" class="mt-3 flex gap-2">
            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
            <input type="hidden" name="pre" value="1">
            <button class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">Pre-Book</button>
            <a href="product_detail.php?id=<?php echo $p['id']; ?>" 
               class="px-4 py-2 rounded-lg border hover:bg-gray-50">Details</a>
          </form>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-12" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Top Picks</h2>
  <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
    <?php 
    $q=mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC LIMIT 6"); 
    while($p=mysqli_fetch_assoc($q)): ?>
      <div class="bg-white rounded-xl shadow hover:shadow-md transition" data-aos="zoom-in">
        <div class="w-full h-56 sm:h-60 md:h-64 bg-gray-50 flex items-center justify-center rounded-t-xl overflow-hidden">
          <img src="<?php echo $p['image'] ? 'assets/images/'.$p['image'] : 'https://via.placeholder.com/600x400?text=Mobile'; ?>" 
               alt="<?php echo htmlspecialchars($p['name']); ?>" 
               class="max-h-full max-w-full object-contain transition-transform duration-200 hover:scale-105">
        </div>
        <div class="p-4">
          <h3 class="font-semibold truncate"><?php echo htmlspecialchars($p['name']); ?></h3>
          <p class="text-blue-600 font-bold mt-1">₹<?php echo number_format($p['price'],2); ?></p>
          <div class="flex gap-2 mt-2">
            <a href="product_detail.php?id=<?php echo $p['id']; ?>" 
               class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">View</a>
            <a href="compare_add.php?id=<?php echo $p['id']; ?>" 
               class="px-4 py-2 rounded-lg border hover:bg-gray-50">Compare</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</section>
<?php include("includes/footer.php"); ?>
