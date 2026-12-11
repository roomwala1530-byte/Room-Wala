<?php
$page_title = 'Manage Bookings';
require_once __DIR__ . '/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $allowed = ['pending','confirmed','cancelled','completed'];
    if (in_array($_POST['status'], $allowed)) {
        $pdo->prepare('UPDATE bookings SET status = ? WHERE booking_id = ?')
            ->execute([$_POST['status'], (int)$_POST['booking_id']]);
        if ($_POST['status'] === 'cancelled') {
            $pdo->prepare("UPDATE payments SET payment_status='refunded' WHERE booking_id=? AND payment_status='paid'")
                ->execute([(int)$_POST['booking_id']]);
        }
        $_SESSION['admin_flash'] = 'Booking updated.';
    }
    header('Location: bookings.php' . (!empty($_GET) ? '?' . http_build_query($_GET) : ''));
    exit;
}

$filter = $_GET['status'] ?? '';
$where = $filter !== '' ? 'WHERE b.status = ?' : '';
$params = $filter !== '' ? [$filter] : [];

$stmt = $pdo->prepare("SELECT b.*, r.room_name, r.city, u.name AS user_name, u.email,
                              p.payment_status, p.payment_method, p.transaction_ref
                       FROM bookings b
                       JOIN rooms r ON b.room_id = r.room_id
                       JOIN users u ON b.user_id = u.user_id
                       LEFT JOIN payments p ON b.booking_id = p.booking_id
                       $where ORDER BY b.created_at DESC");
$stmt->execute($params);
$bookings = $stmt->fetchAll();
?>
<ul class="nav nav-pills mb-3">
  <li class="nav-item"><a class="nav-link <?= $filter===''?'active':'' ?>" href="bookings.php">All</a></li>
  <?php foreach (['pending','confirmed','cancelled','completed'] as $s): ?>
    <li class="nav-item"><a class="nav-link <?= $filter===$s?'active':'' ?>" href="bookings.php?status=<?= $s ?>"><?= ucfirst($s) ?></a></li>
  <?php endforeach; ?>
</ul>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Amount</th><th>Payment</th><th>Status</th><th>Update</th></tr></thead>
      <tbody>
      <?php foreach ($bookings as $b): ?>
        <tr>
          <td><?= $b['booking_id'] ?></td>
          <td><?= e($b['user_name']) ?><br><small class="text-muted"><?= e($b['email']) ?></small></td>
          <td><?= e($b['room_name']) ?><br><small class="text-muted"><?= e($b['city']) ?></small></td>
          <td><?= date('d M y', strtotime($b['check_in'])) ?></td>
          <td><?= date('d M y', strtotime($b['check_out'])) ?></td>
          <td>₹<?= number_format($b['total_amount']) ?></td>
          <td>
            <?= $b['payment_status'] ? '<span class="badge bg-'.($b['payment_status']==='paid'?'success':'danger').'">'.ucfirst($b['payment_status']).'</span>' : '—' ?><br>
            <small class="text-muted"><?= e($b['payment_method'] ?? '') ?> <?= $b['transaction_ref'] ? '<code>'.$b['transaction_ref'].'</code>' : '' ?></small>
          </td>
          <td><span class="badge bg-<?= match($b['status']){'confirmed'=>'success','pending'=>'warning text-dark','cancelled'=>'danger','completed'=>'secondary'} ?>"><?= ucfirst($b['status']) ?></span></td>
          <td>
            <form method="post" class="d-flex gap-1">
              <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
              <input type="hidden" name="status" id="st<?= $b['booking_id'] ?>" value="<?= e($b['status']) ?>">
              <select class="form-select form-select-sm" style="width:auto" onchange="document.getElementById('st<?= $b['booking_id'] ?>').value=this.value;this.form.submit()">
                <?php foreach (['pending','confirmed','cancelled','completed'] as $s): ?>
                  <option value="<?= $s ?>" <?= $b['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$bookings): ?><tr><td colspan="9" class="text-center text-muted py-4">No bookings found.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
