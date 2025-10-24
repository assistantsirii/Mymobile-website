<?php include("../includes/db.php"); if(session_status()===PHP_SESSION_NONE){session_start();}
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){ header("Location: ../login.php"); exit; }
include("../includes/header.php"); ?>
<div class="max-w-6xl mx-auto px-4 py-10" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Admin Dashboard</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <a class="bg-white p-6 rounded-xl shadow hover:shadow-md" href="add_product.php">Add Product</a>
    <a class="bg-white p-6 rounded-xl shadow hover:shadow-md" href="manage_products.php">Manage Products</a>
    <a class="bg-white p-6 rounded-xl shadow hover:shadow-md" href="manage_orders.php">Manage Orders</a>
    <a class="bg-white p-6 rounded-xl shadow hover:shadow-md" href="messages.php">View Messages</a>
  </div>
</div>
<?php include("../includes/footer.php"); ?>
