<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';

    if ($name === '') $errors[] = 'Name cannot be empty.';

    $check = $pdo->prepare('SELECT password FROM users WHERE user_id = ?');
    $check->execute([$_SESSION['user_id']]);
    $hash = $check->fetchColumn();

    if ($new !== '') {
        if (!password_verify($current, $hash)) $errors[] = 'Current password is incorrect.';
        elseif (strlen($new) < 6) $errors[] = 'New password must be at least 6 characters.';
    }

    if (!$errors) {
        if ($new !== '') {
            $pdo->prepare('UPDATE users SET name=?, phone=?, password=? WHERE user_id=?')
                ->execute([$name, $phone, password_hash($new, PASSWORD_DEFAULT), $_SESSION['user_id']]);
        } else {
            $pdo->prepare('UPDATE users SET name=?, phone=? WHERE user_id=?')
                ->execute([$name, $phone, $_SESSION['user_id']]);
        }
        $_SESSION['flash']['success'] = 'Profile updated.';
        redirect('profile.php');
    }
}

$page_title = 'My Profile - Roomwala';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body p-4">
          <h3 class="mb-4">My Profile</h3>
          <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
          <form method="post">
            <div class="mb-3"><label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" value="<?= e($_POST['name'] ?? $user['name']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Email</label>
              <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled></div>
            <div class="mb-3"><label class="form-label">Phone</label>
              <input type="tel" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? $user['phone']) ?>"></div>
            <hr>
            <h6>Change Password (optional)</h6>
            <div class="mb-3"><label class="form-label">Current Password</label>
              <input type="password" name="current_password" class="form-control"></div>
            <div class="mb-3"><label class="form-label">New Password</label>
              <input type="password" name="new_password" class="form-control" minlength="6"></div>
            <button class="btn btn-primary">Save Changes</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
