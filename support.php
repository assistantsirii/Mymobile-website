<?php include('includes/header.php'); ?>
<div class="max-w-4xl mx-auto px-4 py-12" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Help & Customer Support</h2>
  <div class="bg-white rounded-xl shadow divide-y">
    <?php
      $faqs = [
        ['title'=>'Order not delivered / delayed','content'=>'Check your Orders page for status. If delayed beyond 3 days, contact support via Contact Us form.'],
        ['title'=>'Return & Refund policy','content'=>'You can request a return within 7 days of delivery. Refunds are processed to original payment method.'],
        ['title'=>'Payment failed but amount deducted','content'=>'It may be auto-refunded within 5-7 business days. Share payment ID via Contact Us if not received.'],
        ['title'=>'Change address after ordering','content'=>'For COD orders, contact support quickly. For prepaid orders, changes may not be possible if shipped.'],
      ];
    ?>
    <?php foreach($faqs as $i=>$f): ?>
      <details class="p-4" <?php echo $i===0?'open':''; ?>>
        <summary class="cursor-pointer font-semibold"><?php echo $f['title']; ?></summary>
        <div class="mt-2 text-gray-700"><?php echo $f['content']; ?></div>
      </details>
    <?php endforeach; ?>
  </div>
</div>
<?php include('includes/footer.php'); ?>
