<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/header.php';

$rooms_count = $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
$users_count = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$bookings_count = $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
$revenue = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM bookings b JOIN payments p ON b.booking_id=p.booking_id WHERE b.status='confirmed' AND p.payment_status='paid'")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();

$recent = $pdo->query("SELECT b.*, r.room_name, u.name AS user_name FROM bookings b
                       JOIN rooms r ON b.room_id=r.room_id JOIN users u ON b.user_id=u.user_id
                       ORDER BY b.created_at DESC LIMIT 8")->fetchAll();
?>

<div class="row g-4 mb-4">
  <div class="col-md-3"><div class="card p-3"><i class="bi bi-door-open text-primary fs-3"></i>
    <h3 class="mt-2 mb-0"><?= $rooms_count ?></h3><small class="text-muted">Total Rooms</small></div></div>
  <div class="col-md-3"><div class="card p-3"><i class="bi bi-people text-success fs-3"></i>
    <h3 class="mt-2 mb-0"><?= $users_count ?></h3><small class="text-muted">Registered Users</small></div></div>
  <div class="col-md-3"><div class="card p-3"><i class="bi bi-journal-text text-warning fs-3"></i>
    <h3 class="mt-2 mb-0"><?= $bookings_count ?></h3><small class="text-muted">Total Bookings (<?= $pending ?> pending)</small></div></div>
  <div class="col-md-3"><div class="card p-3"><i class="bi bi-cash-stack text-info fs-3"></i>
    <h3 class="mt-2 mb-0">₹<?= number_format($revenue) ?></h3><small class="text-muted">Revenue Collected</small></div></div>
</div>

<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="mb-0">Recent Bookings</h6>
      <a href="bookings.php" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Dates</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $b): ?>
          <tr>
            <td><?= $b['booking_id'] ?></td>
            <td><?= e($b['user_name']) ?></td>
            <td><?= e($b['room_name']) ?></td>
            <td><?= date('d M y', strtotime($b['check_in'])) ?> – <?= date('d M y', strtotime($b['check_out'])) ?></td>
            <td>₹<?= number_format($b['total_amount']) ?></td>
            <td><span class="badge bg-<?= match($b['status']){'confirmed'=>'success','pending'=>'warning text-dark','cancelled'=>'danger','completed'=>'secondary'} ?>"><?= ucfirst($b['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$recent): ?><tr><td colspan="6" class="text-center text-muted py-4">No bookings yet.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
