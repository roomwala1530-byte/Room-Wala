<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('index.php');

$redirect = $_GET['redirect'] ?? ($_POST['redirect'] ?? 'index.php');
// only allow relative paths
if (strpos($redirect, 'http') === 0 || strpos($redirect, '//') === 0) $redirect = 'index.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['flash']['success'] = 'Welcome back, ' . $user['name'] . '!';
        redirect($redirect);
    }
    $errors[] = 'Invalid email or password.';
}

$page_title = 'Login - Roomwala';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card">
        <div class="card-body p-4">
          <h3 class="mb-1">Login</h3>
          <p class="text-muted mb-4">Welcome back! Please sign in.</p>
          <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
          <form method="post">
            <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
            <div class="mb-3"><label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Login</button>
          </form>
          <p class="text-center mt-3 mb-0">No account? <a href="register.php">Sign up free</a></p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
