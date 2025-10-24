<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include("includes/db.php");
include("includes/header.php");

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $plain = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $plain === '') {
        $error = "All fields are required.";
    } else {
        // 🔒 Secure hash for password
        $passHash = password_hash($plain, PASSWORD_DEFAULT);

        $q = "INSERT INTO users(name,email,password,role) 
              VALUES('$name','$email','$passHash','user')";
        if (mysqli_query($conn, $q)) {
            $uid = mysqli_insert_id($conn);

            // ✅ Auto login user after registration
            $_SESSION['user_id'] = $uid;
            $_SESSION['user'] = [
                'id'    => $uid,
                'name'  => $name,
                'email' => $email,
                'role'  => 'user'
            ];

            header("Location: index.php?welcome=1");
            exit;
        } else {
            $error = "Error: " . htmlspecialchars(mysqli_error($conn));
        }
    }
}
?>

<div class="max-w-md mx-auto px-4 py-12" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Create your account</h2>

  <?php if ($error): ?>
    <div class="p-3 bg-red-100 text-red-800 rounded mb-4"><?php echo $error; ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="p-3 bg-green-100 text-green-800 rounded mb-4"><?php echo $success; ?></div>
  <?php endif; ?>

  <form method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">
    <input name="name" class="w-full border rounded-lg p-3" placeholder="Full Name" required />
    <input type="email" name="email" class="w-full border rounded-lg p-3" placeholder="Email" required />
    <input type="password" name="password" class="w-full border rounded-lg p-3" placeholder="Password" required />
    <button name="register" class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Register</button>
  </form>
</div>

<?php include("includes/footer.php"); ?>
