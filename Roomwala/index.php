<?php
$page_title = 'Roomwala - Find & Book PG Rooms';
require_once __DIR__ . '/includes/header.php';

$rooms = $pdo->query("SELECT * FROM rooms WHERE status != 'maintenance' ORDER BY created_at DESC LIMIT 6")->fetchAll();
$stats = $pdo->query('SELECT COUNT(*) AS c FROM rooms')->fetch();
$bookings = $pdo->query("SELECT COUNT(*) AS c FROM bookings WHERE status IN ('pending','confirmed')")->fetch();
?>

<section class="hero">
  <div class="container text-center">
    <h1 class="display-5 fw-bold">Find Your Perfect PG Room</h1>
    <p class="lead mb-4">Browse verified PGs and rental rooms, check availability, and book online in minutes.</p>
    <form class="row g-2 justify-content-center" action="rooms.php" method="get">
      <div class="col-auto">
        <input type="text" name="city" class="form-control form-control-lg" placeholder="City" value="<?= e($_GET['city'] ?? '') ?>">
      </div>
      <div class="col-auto">
        <select name="type" class="form-select form-select-lg">
          <option value="">Any Room Type</option>
          <?php foreach (['single'=>'Single','double'=>'Double','shared'=>'Shared','family'=>'Family'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= ($_GET['type'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-auto">
        <button class="btn btn-light btn-lg px-4"><i class="bi bi-search"></i> Search Rooms</button>
      </div>
    </form>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4 text-center mb-5">
      <div class="col-md-4"><div class="card p-4"><i class="bi bi-building fs-2 text-primary"></i><h4 class="mt-2"><?= $stats['c'] ?>+</h4><p class="text-muted mb-0">Verified PGs</p></div></div>
      <div class="col-md-4"><div class="card p-4"><i class="bi bi-check2-circle fs-2 text-success"></i><h4 class="mt-2"><?= $bookings['c'] ?>+</h4><p class="text-muted mb-0">Active Bookings</p></div></div>
      <div class="col-md-4"><div class="card p-4"><i class="bi bi-shield-check fs-2 text-info"></i><h4 class="mt-2">100%</h4><p class="text-muted mb-0">Secure Payments</p></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Featured Rooms</h2>
      <a href="rooms.php" class="btn btn-outline-primary">View All Rooms</a>
    </div>
    <div class="row g-4">
      <?php foreach ($rooms as $r): ?>
      <div class="col-md-4">
        <div class="card h-100 position-relative">
          <img src="<?= e($r['image']) ?>" class="room-img" alt="<?= e($r['room_name']) ?>" onerror="this.src='assets/img/placeholder.svg'">
          <span class="badge bg-primary badge-type text-capitalize"><?= e($r['room_type']) ?></span>
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= e($r['room_name']) ?></h5>
            <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> <?= e($r['address']) ?>, <?= e($r['city']) ?></p>
            <p class="mb-2"><strong class="text-primary">₹<?= number_format($r['price_per_month']) ?></strong><span class="text-muted"> /month</span></p>
            <div class="mb-3">
              <?php foreach (array_slice(explode(',', $r['amenities'] ?? ''), 0, 4) as $a): ?>
                <span class="badge bg-light text-dark border amenity-chip"><?= e(trim($a)) ?></span>
              <?php endforeach; ?>
            </div>
            <a href="room.php?id=<?= $r['room_id'] ?>" class="btn btn-primary mt-auto">View &amp; Book</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$rooms): ?>
        <div class="col-12"><div class="alert alert-info">No rooms listed yet. Check back soon!</div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-4">How It Works</h2>
    <div class="row g-4 text-center">
      <div class="col-md-4"><div class="p-3"><i class="bi bi-search fs-1 text-primary"></i><h5 class="mt-2">1. Search Rooms</h5><p class="text-muted">Filter by city, room type and budget to find the right PG.</p></div></div>
      <div class="col-md-4"><div class="p-3"><i class="bi bi-calendar-check fs-1 text-success"></i><h5 class="mt-2">2. Check Availability</h5><p class="text-muted">Pick your check-in and check-out dates and confirm the room is free.</p></div></div>
      <div class="col-md-4"><div class="p-3"><i class="bi bi-receipt fs-1 text-warning"></i><h5 class="mt-2">3. Book &amp; Pay</h5><p class="text-muted">Confirm your booking, pay the rent and deposit, and get your receipt.</p></div></div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
