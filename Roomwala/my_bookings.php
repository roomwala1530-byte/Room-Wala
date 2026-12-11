<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$stmt = $pdo->prepare("SELECT b.*, r.room_name, r.city, r.address, p.payment_status, p.payment_method, p.transaction_ref
                       FROM bookings b
                       JOIN rooms r ON b.room_id = r.room_id
                       LEFT JOIN payments p ON b.booking_id = p.booking_id
                       WHERE b.user_id = ?
                       ORDER BY b.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

$page_title = 'My Bookings - Roomwala';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h2 class="mb-4">My Bookings</h2>
  <?php if (!$bookings): ?>
    <div class="alert alert-info">You have no bookings yet. <a href="rooms.php">Browse rooms</a>.</div>
  <?php endif; ?>
  <div class="row g-4">
    <?php foreach ($bookings as $b): ?>
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="row align-items-center">
            <div class="col-md-5">
              <h5 class="mb-1"><?= e($b['room_name']) ?></h5>
              <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> <?= e($b['address']) ?>, <?= e($b['city']) ?></p>
              <p class="small mb-0"><i class="bi bi-calendar"></i>
                <?= date('d M Y', strtotime($b['check_in'])) ?> &rarr; <?= date('d M Y', strtotime($b['check_out'])) ?></p>
            </div>
            <div class="col-md-3 mt-3 mt-md-0">
              <span class="badge bg-<?= match($b['status']) {
                  'confirmed' => 'success', 'pending' => 'warning text-dark',
                  'cancelled' => 'danger', 'completed' => 'secondary' } ?> fs-6"><?= ucfirst($b['status']) ?></span>
              <p class="small text-muted mt-2 mb-0">
                Payment: <?= $b['payment_status'] ? ucfirst($b['payment_status']) : 'N/A' ?>
                <?= $b['payment_method'] ? '('.e($b['payment_method']).')' : '' ?>
              </p>
            </div>
            <div class="col-md-2 mt-3 mt-md-0">
              <strong>₹<?= number_format($b['total_amount']) ?></strong>
              <p class="small text-muted mb-0">Booking #<?= $b['booking_id'] ?></p>
            </div>
            <div class="col-md-2 mt-3 mt-md-0 text-md-end">
              <a href="receipt.php?id=<?= $b['booking_id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt"></i> Receipt</a>
              <?php if (in_array($b['status'], ['pending','confirmed'])): ?>
                <a href="cancel_booking.php?id=<?= $b['booking_id'] ?>" class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Cancel this booking?')">Cancel</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
