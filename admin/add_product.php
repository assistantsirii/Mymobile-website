<?php 
include("../includes/db.php"); 
if(session_status()===PHP_SESSION_NONE){session_start();}

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){ 
  header("Location: ../login.php"); 
  exit; 
}
include("../includes/header.php");

$id = (int)($_GET['id'] ?? 0);
if($id <= 0){ 
  echo "<div class='p-4 bg-red-100 text-red-800'>Invalid product ID</div>"; 
  include("../includes/footer.php"); 
  exit; 
}

// Fetch product
$res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($res);
if(!$product){ 
  echo "<div class='p-4 bg-red-100 text-red-800'>Product not found</div>"; 
  include("../includes/footer.php"); 
  exit; 
}

$msg = "";
// Handle update
if(isset($_POST['update'])){
  $name  = mysqli_real_escape_string($conn, $_POST['name']);
  $brand = mysqli_real_escape_string($conn, $_POST['brand']);
  $price = (float)$_POST['price'];
  $stock = (int)$_POST['stock'];
  $desc  = mysqli_real_escape_string($conn, $_POST['description']);
  $feat  = mysqli_real_escape_string($conn, $_POST['features']);
  $isNew = isset($_POST['is_new']) ? 1 : 0;

  // Image update (optional)
  $image = $product['image'];
  if(!empty($_FILES['image']['name'])){
    $imgName = time().'_'.basename($_FILES['image']['name']);
    $target = "../assets/images/".$imgName;
    if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
      // optional: delete old image if exists
      if($product['image'] && file_exists("../assets/images/".$product['image'])){
        @unlink("../assets/images/".$product['image']);
      }
      $image = $imgName;
    }
  }

  $q = "UPDATE products 
    SET name='$name',
        brand='$brand',
        price=$price,
        stock=$stock,
        description='$desc',
        features='$feat',
        image='$image',
        is_new=$isNew
    WHERE id=$id";

  if(mysqli_query($conn, $q)){
    header("Location: manage_products.php?updated=1");
    exit;
  } else {
    $msg = "Error updating product: ".mysqli_error($conn);
  }
}
?>

<div class="max-w-3xl mx-auto px-4 py-10" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Edit Product</h2>

  <?php if($msg): ?>
    <div class="p-3 mb-4 rounded bg-red-100 text-red-800"><?php echo $msg; ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow space-y-4">
    
    <div>
      <label class="block font-semibold mb-1">Name</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" class="w-full border rounded-lg p-3" required>
    </div>

    <div>
      <label class="block font-semibold mb-1">Brand</label>
      <input type="text" name="brand" value="<?php echo htmlspecialchars($product['brand']); ?>" class="w-full border rounded-lg p-3" required>
    </div>

    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block font-semibold mb-1">Price</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" class="w-full border rounded-lg p-3" required>
      </div>
      <div>
        <label class="block font-semibold mb-1">Stock</label>
        <input type="number" name="stock" value="<?php echo $product['stock']; ?>" class="w-full border rounded-lg p-3" required>
      </div>
    </div>

    <div>
      <label class="block font-semibold mb-1">Description</label>
      <textarea name="description" rows="3" class="w-full border rounded-lg p-3"><?php echo htmlspecialchars($product['description']); ?></textarea>
    </div>

    <div>
      <label class="block font-semibold mb-1">Features</label>
      <textarea name="features" rows="3" class="w-full border rounded-lg p-3"><?php echo htmlspecialchars($product['features']); ?></textarea>
    </div>

    <div>
      <label class="block font-semibold mb-1">Image</label><br>
      <?php if($product['image']): ?>
        <img src="../assets/images/<?php echo $product['image']; ?>" class="w-32 mb-2 rounded border">
      <?php endif; ?>
      <input type="file" name="image" class="w-full border rounded-lg p-2">
    </div>

    <div>
      <label class="flex items-center gap-2">
        <input type="checkbox" name="is_new" <?php if($product['is_new']) echo "checked"; ?>> Mark as New (Pre-Book)
      </label>
    </div>

    <button type="submit" name="update" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Product</button>
  </form>
</div>

<?php include("../includes/footer.php"); ?>
