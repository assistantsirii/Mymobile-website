<?php
// login.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include("includes/db.php");
include("includes/header.php");

$error = "";
// optional redirect (example: ?redirect=checkout.php). Only allow known internal pages.
$redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? '';
$goto_after_login = 'index.php';
if ($redirect) {
  $path = parse_url($redirect, PHP_URL_PATH) ?: $redirect;
  $base = basename($path);
  $allowed = ['checkout.php','cart.php','index.php','products.php','product_detail.php','orders.php'];
  if (in_array($base, $allowed, true)) {
    // preserve query if user passed it (e.g. product_detail.php?id=5)
    $goto_after_login = $redirect;
  }
}

if (isset($_POST['login'])) {
  $email = mysqli_real_escape_string($conn, trim($_POST['email']));
  $plain = $_POST['password'] ?? '';

  if ($email === '' || $plain === '') {
    $error = "Please enter email and password.";
  } else {
    // fetch user by email
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    if ($res && mysqli_num_rows($res) === 1) {
      $user = mysqli_fetch_assoc($res);
      $dbPass = $user['password'];

      $ok = false;
      // 1) if stored with password_hash() (bcrypt/argon2), verify using password_verify
      if (password_verify($plain, $dbPass)) {
        $ok = true;
      } else {
        // 2) fallback for old MD5-hashed passwords
        if (md5($plain) === $dbPass) {
          $ok = true;
          // OPTIONAL: here you could re-hash the password with password_hash and update DB
          // $newHash = password_hash($plain, PASSWORD_DEFAULT);
          // mysqli_query($conn, "UPDATE users SET password='".mysqli_real_escape_string($conn,$newHash)."' WHERE id=".$user['id']);
        }
      }

      if ($ok) {
        // set consistent session variables used across the app
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user'] = [
          'id'    => (int)$user['id'],
          'name'  => $user['name'] ?? '',
          'email' => $user['email'] ?? '',
          'role'  => $user['role'] ?? 'user'
        ];

        // OPTIONAL: If you want to migrate session-cart to DB-cart on login, do it here.

        // Redirect to allowed page
        header("Location: " . $goto_after_login);
        exit;
      } else {
        $error = "Invalid email or password.";
      }
    } else {
      $error = "Invalid email or password.";
    }
  }
}
?>

<div class="max-w-md mx-auto px-4 py-12" data-aos="fade-up">
  <h2 class="text-2xl font-bold mb-6">Login</h2>

  <?php if ($error): ?>
    <div class="p-3 bg-red-100 text-red-800 rounded mb-4"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">
    <input type="email" name="email" class="w-full border rounded-lg p-3" placeholder="Email" required />
    <input type="password" name="password" class="w-full border rounded-lg p-3" placeholder="Password" required />
    <!-- preserve redirect if present -->
    <?php if (!empty($redirect)): ?>
      <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
    <?php endif; ?>
    <button name="login" class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Login</button>
  </form>
</div>

<?php include("includes/footer.php"); ?>
