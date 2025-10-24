<?php include("includes/db.php"); include("includes/header.php"); ?>
<div class="max-w-6xl mx-auto px-4 py-10 bg-gray-50 min-h-screen" data-aos="fade-up">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">All Mobiles</h2>
    <form method="GET" class="flex gap-2">
      <input type="text" name="q" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>" class="border rounded-lg p-2" placeholder="Search mobiles...">
      <input type="hidden" name="brand" value="<?php echo isset($_GET['brand'])?htmlspecialchars($_GET['brand']):''; ?>">
      <button class="px-4 py-2 rounded-lg bg-gray-900 text-white">Search</button>
    </form>
  </div>

  <div class="mb-6 flex flex-wrap gap-2">
    <?php $brands=['Apple','Samsung','OnePlus','Xiaomi','Google','Realme','iQOO','Vivo','Oppo']; $active=isset($_GET['brand'])?$_GET['brand']:''; ?>
    <a href="products.php" class="px-3 py-1.5 rounded-full border <?php echo $active==''?'bg-gray-900 text-white':''; ?>">All</a>
    <?php foreach($brands as $b): ?>
      <a href="products.php?brand=<?php echo urlencode($b); ?>" class="px-3 py-1.5 rounded-full border <?php echo $active==$b?'bg-gray-900 text-white':''; ?>"><?php echo $b; ?></a>
    <?php endforeach; ?>
    <a href="products.php?new=1" class="px-3 py-1.5 rounded-full border <?php echo isset($_GET['new'])?'bg-blue-600 text-white':''; ?>">New</a>
  </div>

  <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
    <?php
      $where = [];
      if(!empty($_GET['q'])){ $q = mysqli_real_escape_string($conn,$_GET['q']); $where[] = "(name LIKE '%$q%' OR brand LIKE '%$q%')"; }
      if(!empty($_GET['brand'])){ $b = mysqli_real_escape_string($conn,$_GET['brand']); $where[] = "brand='$b'"; }
      if(isset($_GET['new'])){ $where[] = "is_new=1"; }
      $cond = $where ? ("WHERE ".implode(" AND ",$where)) : "";
      $sql="SELECT * FROM products $cond ORDER BY id DESC";
      $rs=mysqli_query($conn,$sql);
      while($p=mysqli_fetch_assoc($rs)):
    ?>
      <div class="bg-white rounded-xl shadow hover:shadow-md transition" data-aos="zoom-in">
        <div class="w-full h-64 bg-white flex items-center justify-center rounded-t-xl border-b">
          <img src="<?php echo $p['image'] ? 'assets/images/'.$p['image'] : 'https://via.placeholder.com/300x300?text=Mobile'; ?>" 
               class="max-h-60 max-w-full object-contain p-4">
        </div>
        <div class="p-4">
          <h3 class="font-semibold truncate"><?php echo htmlspecialchars($p['name']); ?></h3>
          <p class="text-sm text-gray-500"><?php echo htmlspecialchars($p['brand']); ?></p>
          <p class="text-blue-600 font-bold mt-1">₹<?php echo number_format($p['price'],2); ?></p>

          <?php if($p['stock'] > 0): ?>
            <div class="flex gap-2 mt-2">
              <a href="product_detail.php?id=<?php echo $p['id']; ?>" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">View</a>
              <a href="compare_add.php?id=<?php echo $p['id']; ?>" class="px-4 py-2 rounded-lg border hover:bg-gray-50">Compare</a>
            </div>
            <p class="text-sm text-green-600 mt-1">In Stock: <?php echo $p['stock']; ?></p>
          <?php else: ?>
            <div class="mt-3">
              <span class="px-4 py-2 rounded-lg bg-red-100 text-red-600 font-semibold">Stock Not Available</span>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<?php include("includes/footer.php"); ?>
