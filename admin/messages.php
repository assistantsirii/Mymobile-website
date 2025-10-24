<?php include("../includes/db.php"); if(session_status()===PHP_SESSION_NONE){session_start();}
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){ header("Location: ../login.php"); exit; }
include("../includes/header.php");
$m = mysqli_query($conn,"SELECT * FROM contact_messages ORDER BY id DESC");
?>
<div class="max-w-6xl mx-auto px-4 py-10" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Customer Messages</h2>
  <div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-gray-100 text-left"><tr><th class="p-3">#</th><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Subject</th><th class="p-3">Message</th><th class="p-3">Date</th></tr></thead>
      <tbody>
        <?php while($r=mysqli_fetch_assoc($m)): ?>
        <tr class="border-t">
          <td class="p-3"><?php echo $r['id']; ?></td>
          <td class="p-3"><?php echo htmlspecialchars($r['name']); ?></td>
          <td class="p-3"><?php echo htmlspecialchars($r['email']); ?></td>
          <td class="p-3"><?php echo htmlspecialchars($r['subject']); ?></td>
          <td class="p-3 text-sm text-gray-700"><?php echo nl2br(htmlspecialchars($r['message'])); ?></td>
          <td class="p-3"><?php echo $r['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include("../includes/footer.php"); ?>
