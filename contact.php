<?php include('includes/db.php'); include('includes/header.php'); ?>
<div class="max-w-3xl mx-auto px-4 py-12" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Contact Us</h2>
  <?php
  if(isset($_POST['send'])){
    $name=mysqli_real_escape_string($conn,$_POST['name']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $subject=mysqli_real_escape_string($conn,$_POST['subject']);
    $message=mysqli_real_escape_string($conn,$_POST['message']);
    mysqli_query($conn,"INSERT INTO contact_messages(name,email,subject,message) VALUES('$name','$email','$subject','$message')");
    echo '<div class="p-3 bg-green-100 text-green-800 rounded mb-4">Thanks! We have received your message.</div>';
  }
  ?>
  <form method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">
    <input name="name" class="w-full border rounded-lg p-3" placeholder="Your Name" required />
    <input type="email" name="email" class="w-full border rounded-lg p-3" placeholder="Your Email" required />
    <input name="subject" class="w-full border rounded-lg p-3" placeholder="Subject" />
    <textarea name="message" class="w-full border rounded-lg p-3" rows="5" placeholder="Your message..." required></textarea>
    <button name="send" class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700">Send</button>
  </form>
</div>
<?php include('includes/footer.php'); ?>
