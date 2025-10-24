<?php include("../includes/db.php"); if(session_status()===PHP_SESSION_NONE){session_start();}
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){ header("Location: ../login.php"); exit; }
include("../includes/header.php");
if(isset($_GET['mark']) && isset($_GET['id'])){
  $id=(int)$_GET['id']; $st=$_GET['mark']=='done'?'Completed':($_GET['mark']=='pre'?'Pre-Booked':'Cancelled');
  mysqli_query($conn,"UPDATE orders SET status='$st' WHERE id=$id"); header("Location: manage_orders.php"); exit;
}
$o = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");
?>
<div class="max-w-6xl mx-auto px-4 py-10" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Manage Orders</h2>
  <div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-gray-100 text-left"><tr><th class="p-3">Order #</th><th class="p-3">User</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3">Payment</th><th class="p-3">Date</th><th class="p-3">Action</th></tr></thead>
      <tbody>
        <?php while($ord=mysqli_fetch_assoc($o)): $u=mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM users WHERE id=".$ord['user_id'])); ?>
        <tr class="border-t">
          <td class="p-3">#<?php echo $ord['id']; ?></td>
          <td class="p-3"><?php echo htmlspecialchars($u['name']); ?></td>
          <td class="p-3">₹<?php echo number_format($ord['total_amount'],2); ?></td>
          <td class="p-3"><?php echo $ord['status']; ?></td>
          <td class="p-3"><?php echo $ord['payment_method']; ?></td>
          <td class="p-3"><?php echo $ord['order_date']; ?></td>
          <td class="p-3 space-x-3">
            <a class="text-green-700" href="?id=<?php echo $ord['id']; ?>&mark=done">Mark Completed</a>
            <a class="text-indigo-700" href="?id=<?php echo $ord['id']; ?>&mark=pre">Mark Pre-Booked</a>
            <a class="text-red-700" href="?id=<?php echo $ord['id']; ?>&mark=cancel">Cancel</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include("../includes/footer.php"); ?>
