<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT b.*, r.room_name, r.address, r.city, r.room_type, u.name AS user_name, u.email, u.phone,
                              p.payment_method, p.payment_status, p.transaction_ref, p.paid_at
                       FROM bookings b
                       JOIN rooms r ON b.room_id = r.room_id
                       JOIN users u ON b.user_id = u.user_id
                       LEFT JOIN payments p ON b.booking_id = p.booking_id
                       WHERE b.booking_id = ? AND b.user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$b = $stmt->fetch();

if (!$b) { flash('error', 'Receipt not found.'); redirect('my_bookings.php'); }

$page_title = 'Receipt #' . $id . ' - Roomwala';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
              <h2 class="mb-0"><i class="bi bi-receipt"></i> Booking Receipt</h2>
              <p class="text-muted mb-0">Receipt #<?= $b['booking_id'] ?> &middot; <?= date('d M Y, h:i A', strtotime($b['created_at'])) ?></p>
            </div>
            <span class="badge bg-<?= match($b['status']) {
                'confirmed' => 'success', 'pending' => 'warning text-dark',
                'cancelled' => 'danger', 'completed' => 'secondary' } ?> fs-6 align-self-center"><?= ucfirst($b['status']) ?></span>
          </div>

          <table class="table">
            <tr><td class="text-muted" width="40%">Guest Name</td><td><strong><?= e($b['user_name']) ?></strong></td></tr>
            <tr><td class="text-muted">Email</td><td><?= e($b['email']) ?></td></tr>
            <tr><td class="text-muted">Phone</td><td><?= e($b['phone'] ?: '—') ?></td></tr>
            <tr><td class="text-muted">Room</td><td><strong><?= e($b['room_name']) ?></strong> (<?= ucfirst($b['room_type']) ?>)</td></tr>
            <tr><td class="text-muted">Address</td><td><?= e($b['address']) ?>, <?= e($b['city']) ?></td></tr>
            <tr><td class="text-muted">Check-in</td><td><?= date('d M Y', strtotime($b['check_in'])) ?></td></tr>
            <tr><td class="text-muted">Check-out</td><td><?= date('d M Y', strtotime($b['check_out'])) ?></td></tr>
          </table>

          <hr>
          <table class="table">
            <tr><td>Rent</td><td class="text-end">₹<?= number_format($b['monthly_rent']) ?></td></tr>
            <tr><td>Security Deposit</td><td class="text-end">₹<?= number_format($b['deposit']) ?></td></tr>
            <tr class="fw-bold fs-5"><td>Total Paid</td><td class="text-end text-primary">₹<?= number_format($b['total_amount']) ?></td></tr>
          </table>

          <table class="table table-sm">
            <tr><td class="text-muted">Payment Method</td><td><?= e(ucfirst(str_replace('_',' ',$b['payment_method'] ?? '—'))) ?></td></tr>
            <tr><td class="text-muted">Payment Status</td><td><?= $b['payment_status'] ? ucfirst($b['payment_status']) : '—' ?></td></tr>
            <tr><td class="text-muted">Transaction Ref</td><td><code><?= e($b['transaction_ref'] ?? '—') ?></code></td></tr>
          </table>

          <div class="d-flex gap-2 mt-3">
            <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Print Receipt</button>
            <a href="my_bookings.php" class="btn btn-primary">Back to My Bookings</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
