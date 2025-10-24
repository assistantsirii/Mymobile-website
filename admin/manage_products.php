<?php 
include("../includes/db.php"); 
if(session_status()===PHP_SESSION_NONE){session_start();}
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){ 
  header("Location: ../login.php"); 
  exit; 
}
include("../includes/header.php");

// Delete product
if(isset($_GET['del'])){ 
  $id=(int)$_GET['del']; 
  mysqli_query($conn,"DELETE FROM products WHERE id=$id"); 
  header("Location: manage_products.php?deleted=1"); 
  exit; 
}

$ps = mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
?>
<div class="max-w-6xl mx-auto px-4 py-10" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Manage Products</h2>

  <!-- ✅ Success/Error Messages -->
  <?php if(isset($_GET['added'])): ?>
    <div class="p-3 mb-4 bg-green-100 text-green-800 rounded">✅ New product added successfully.</div>
  <?php endif; ?>

  <?php if(isset($_GET['updated'])): ?>
    <div class="p-3 mb-4 bg-blue-100 text-blue-800 rounded">✅ Product updated successfully.</div>
  <?php endif; ?>

  <?php if(isset($_GET['deleted'])): ?>
    <div class="p-3 mb-4 bg-red-100 text-red-800 rounded">🗑️ Product deleted successfully.</div>
  <?php endif; ?>

  <div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-gray-100 text-left">
        <tr>
          <th class="p-3">#</th>
          <th class="p-3">Name</th>
          <th class="p-3">Brand</th>
          <th class="p-3">Price</th>
          <th class="p-3">Stock</th>
          <th class="p-3">New</th>
          <th class="p-3">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($p=mysqli_fetch_assoc($ps)): ?>
        <tr class="border-t">
          <td class="p-3"><?php echo $p['id']; ?></td>
          <td class="p-3"><?php echo htmlspecialchars($p['name']); ?></td>
          <td class="p-3"><?php echo htmlspecialchars($p['brand']); ?></td>
          <td class="p-3">₹<?php echo number_format($p['price'],2); ?></td>
          <td class="p-3">
            <?php echo $p['stock'] > 0 ? $p['stock'] : '<span class="text-red-600 font-semibold">Out of Stock</span>'; ?>
          </td>
          <td class="p-3"><?php echo $p['is_new']?'Yes':'No'; ?></td>
          <td class="p-3 flex gap-3">
            <a class="text-blue-600" href="edit_product.php?id=<?php echo $p['id']; ?>">Edit</a>
            <a class="text-red-600" href="?del=<?php echo $p['id']; ?>" onclick="return confirm('Delete product?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include("../includes/footer.php"); ?> 
