<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$room_id = (int)($_GET['room_id'] ?? $_POST['room_id'] ?? 0);
$check_in = $_GET['check_in'] ?? $_POST['check_in'] ?? '';
$check_out = $_GET['check_out'] ?? $_POST['check_out'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM rooms WHERE room_id = ? AND status != 'maintenance'");
$stmt->execute([$room_id]);
$room = $stmt->fetch();

if (!$room || !$check_in || !$check_out || $check_out <= $check_in) {
    flash('error', 'Invalid booking request.');
    redirect('rooms.php');
}

$totals = booking_total($room, $check_in, $check_out);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? 'cash';

    // Re-verify availability inside transaction to prevent double booking
    $pdo->beginTransaction();
    try {
        if (!room_available($room_id, $check_in, $check_out)) {
            $pdo->rollBack();
            flash('error', 'Sorry, this room was just booked for those dates.');
            redirect('room.php?id=' . $room_id);
        }

        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, room_id, check_in, check_out, monthly_rent, deposit, total_amount, status)
                               VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed')");
        $stmt->execute([$_SESSION['user_id'], $room_id, $check_in, $check_out,
                        $totals['rent'], $totals['deposit'], $totals['total']]);
        $booking_id = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO payments (booking_id, amount, payment_method, payment_status, transaction_ref, paid_at)
                               VALUES (?, ?, ?, 'paid', ?, NOW())");
        $ref = 'RW' . strtoupper(bin2hex(random_bytes(4)));
        $stmt->execute([$booking_id, $totals['total'], $payment_method, $ref]);

        $pdo->commit();
        redirect('receipt.php?id=' . $booking_id);
    } catch (Exception $ex) {
        $pdo->rollBack();
        $errors[] = 'Booking failed. Please try again.';
    }
}

$page_title = 'Confirm Booking - Roomwala';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <h2 class="mb-4">Confirm Your Booking</h2>
      <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="card h-100">
            <div class="card-body">
              <h5>Room Details</h5>
              <p><strong><?= e($room['room_name']) ?></strong></p>
              <p class="text-muted small"><i class="bi bi-geo-alt"></i> <?= e($room['address']) ?>, <?= e($room['city']) ?></p>
              <table class="table table-sm">
                <tr><td>Check-in</td><td><strong><?= date('d M Y', strtotime($check_in)) ?></strong></td></tr>
                <tr><td>Check-out</td><td><strong><?= date('d M Y', strtotime($check_out)) ?></strong></td></tr>
                <tr><td>Duration</td><td><?= $totals['months'] ?> month(s)</td></tr>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card h-100">
            <div class="card-body">
              <h5>Payment</h5>
              <form method="post">
                <input type="hidden" name="room_id" value="<?= $room_id ?>">
                <input type="hidden" name="check_in" value="<?= e($check_in) ?>">
                <input type="hidden" name="check_out" value="<?= e($check_out) ?>">
                <div class="mb-3">
                  <label class="form-label">Payment Method</label>
                  <select name="payment_method" class="form-select">
                    <option value="upi">UPI</option>
                    <option value="card">Credit / Debit Card</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="cash">Pay at Property (Cash)</option>
                  </select>
                </div>
                <ul class="list-group list-group-flush mb-3">
                  <li class="list-group-item d-flex justify-content-between"><span>Rent (<?= $totals['months'] ?> mo)</span><span>₹<?= number_format($totals['rent']) ?></span></li>
                  <li class="list-group-item d-flex justify-content-between"><span>Deposit</span><span>₹<?= number_format($totals['deposit']) ?></span></li>
                  <li class="list-group-item d-flex justify-content-between fw-bold"><span>Total Payable</span><span class="text-primary">₹<?= number_format($totals['total']) ?></span></li>
                </ul>
                <button class="btn btn-success w-100 btn-lg"><i class="bi bi-check-circle"></i> Confirm &amp; Pay</button>
                <a href="room.php?id=<?= $room_id ?>" class="btn btn-link w-100 mt-2">Cancel</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
