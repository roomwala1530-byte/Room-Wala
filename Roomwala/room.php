<?php
require_once __DIR__ . '/includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE room_id = ? AND status != 'maintenance'");
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    flash('error', 'Room not found.');
    redirect('rooms.php');
}

// Default booking dates (today -> +30 days)
$min_date = date('Y-m-d');
$def_out = date('Y-m-d', strtotime('+30 days'));

// If dates provided, check availability
$check_in = $_GET['check_in'] ?? $min_date;
$check_out = $_GET['check_out'] ?? $def_out;
$available = null;
$totals = null;
if ($check_in && $check_out && $check_out > $check_in) {
    $available = room_available($room['room_id'], $check_in, $check_out);
    if ($available) $totals = booking_total($room, $check_in, $check_out);
}

$page_title = $room['room_name'] . ' - Roomwala';
?>

<div class="container py-5">
  <nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
    <li class="breadcrumb-item"><a href="rooms.php">Rooms</a></li>
    <li class="breadcrumb-item active"><?= e($room['room_name']) ?></li>
  </ol></nav>

  <div class="row g-4">
    <div class="col-lg-7">
      <img src="<?= e($room['image']) ?>" class="img-fluid rounded shadow-sm w-100" style="max-height:420px;object-fit:cover" alt="<?= e($room['room_name']) ?>" onerror="this.src='assets/img/placeholder.svg'">
      <div class="card mt-4">
        <div class="card-body">
          <h3><?= e($room['room_name']) ?></h3>
          <p class="text-muted"><i class="bi bi-geo-alt"></i> <?= e($room['address']) ?>, <?= e($room['city']) ?>
             &nbsp; <span class="badge bg-secondary text-capitalize"><?= e($room['room_type']) ?></span>
             &nbsp; <span class="badge bg-info text-dark"><?= e($room['gender_preference']) ?></span></p>
          <p><?= nl2br(e($room['description'])) ?></p>
          <h5>Amenities</h5>
          <div>
            <?php foreach (array_filter(array_map('trim', explode(',', $room['amenities'] ?? ''))) as $a): ?>
              <span class="badge bg-light text-dark border amenity-chip me-1 mb-1"><i class="bi bi-check2 text-success"></i> <?= e($a) ?></span>
            <?php endforeach; ?>
          </div>
          <hr>
          <p class="mb-0"><strong><?= (int)$room['total_units'] ?></strong> unit(s) available &nbsp;|&nbsp;
             <strong>Deposit:</strong> ₹<?= number_format($room['deposit']) ?></p>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card sticky-top" style="top:90px">
        <div class="card-body">
          <h4 class="text-primary">₹<?= number_format($room['price_per_month']) ?><small class="text-muted fs-6"> /month</small></h4>
          <form method="get" class="mb-3">
            <input type="hidden" name="id" value="<?= $room['room_id'] ?>">
            <div class="row g-2">
              <div class="col-6"><label class="form-label small">Check-in</label>
                <input type="date" name="check_in" class="form-control" min="<?= $min_date ?>" value="<?= e($check_in) ?>" required></div>
              <div class="col-6"><label class="form-label small">Check-out</label>
                <input type="date" name="check_out" class="form-control" min="<?= $min_date ?>" value="<?= e($check_out) ?>" required></div>
            </div>
            <button class="btn btn-outline-primary w-100 mt-2"><i class="bi bi-calendar-check"></i> Check Availability</button>
          </form>

          <?php if ($available === false): ?>
            <div class="alert alert-danger py-2"><i class="bi bi-x-circle"></i> Not available for the selected dates.</div>
          <?php elseif ($available === true && $totals): ?>
            <div class="alert alert-success py-2"><i class="bi bi-check-circle"></i> Available for your dates!</div>
            <ul class="list-group list-group-flush mb-3">
              <li class="list-group-item d-flex justify-content-between"><span>Rent (<?= $totals['months'] ?> month<?= $totals['months']>1?'s':'' ?>)</span><span>₹<?= number_format($totals['rent']) ?></span></li>
              <li class="list-group-item d-flex justify-content-between"><span>Security Deposit</span><span>₹<?= number_format($totals['deposit']) ?></span></li>
              <li class="list-group-item d-flex justify-content-between fw-bold"><span>Total</span><span class="text-primary">₹<?= number_format($totals['total']) ?></span></li>
            </ul>
            <?php if (is_logged_in()): ?>
              <a class="btn btn-primary w-100 btn-lg" href="book.php?room_id=<?= $room['room_id'] ?>&check_in=<?= urlencode($check_in) ?>&check_out=<?= urlencode($check_out) ?>">
                <i class="bi bi-bookmark-check"></i> Book This Room
              </a>
            <?php else: ?>
              <a class="btn btn-primary w-100 btn-lg" href="login.php?redirect=<?= urlencode('room.php?id='.$room['room_id'].'&check_in='.$check_in.'&check_out='.$check_out) ?>">
                <i class="bi bi-box-arrow-in-right"></i> Login to Book
              </a>
              <a class="btn btn-outline-secondary w-100 mt-2" href="register.php">New here? Create account</a>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
