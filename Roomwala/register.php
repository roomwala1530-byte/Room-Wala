<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('index.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['flash']['success'] = 'Welcome to Roomwala, ' . $name . '!';
            redirect('index.php');
        }
    }
}

$page_title = 'Sign Up - Roomwala';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card">
        <div class="card-body p-4">
          <h3 class="mb-1">Create Account</h3>
          <p class="text-muted mb-4">Sign up to book rooms online.</p>
          <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
          <form method="post">
            <div class="mb-3"><label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Phone</label>
              <input type="tel" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required minlength="6"></div>
            <div class="mb-3"><label class="form-label">Confirm Password</label>
              <input type="password" name="confirm" class="form-control" required></div>
            <button class="btn btn-primary w-100">Sign Up</button>
          </form>
          <p class="text-center mt-3 mb-0">Already have an account? <a href="login.php">Login</a></p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
