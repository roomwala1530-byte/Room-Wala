<?php
$page_title = 'Manage Users';
require_once __DIR__ . '/header.php';

if (isset($_GET['delete'])) {
    $del = (int)$_GET['delete'];
    try {
        $pdo->prepare('DELETE FROM users WHERE user_id = ?')->execute([$del]);
        $_SESSION['admin_flash'] = 'User deleted.';
    } catch (PDOException $ex) {
        $_SESSION['admin_flash'] = 'Cannot delete user with bookings.';
        $_SESSION['admin_flash_type'] = 'danger';
    }
    header('Location: users.php'); exit;
}

$users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM bookings b WHERE b.user_id=u.user_id) AS booking_count
                      FROM users u ORDER BY u.created_at DESC")->fetchAll();
?>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Joined</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= $u['user_id'] ?></td>
          <td><strong><?= e($u['name']) ?></strong></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['phone'] ?: '—') ?></td>
          <td><?= $u['booking_count'] ?></td>
          <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
          <td><a href="users.php?delete=<?= $u['user_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user and their bookings?')"><i class="bi bi-trash"></i></a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$users): ?><tr><td colspan="7" class="text-center text-muted py-4">No users yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
