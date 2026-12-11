<?php
$page_title = 'Browse Rooms - Roomwala';
require_once __DIR__ . '/includes/header.php';

$city = trim($_GET['city'] ?? '');
$type = $_GET['type'] ?? '';
$gender = $_GET['gender'] ?? '';
$max_price = (float)($_GET['max_price'] ?? 0);

$where = ["status != 'maintenance'"];
$params = [];
if ($city !== '') { $where[] = 'city LIKE ?'; $params[] = "%$city%"; }
if ($type !== '') { $where[] = 'room_type = ?'; $params[] = $type; }
if ($gender !== '') { $where[] = 'gender_preference = ?'; $params[] = $gender; }
if ($max_price > 0) { $where[] = 'price_per_month <= ?'; $params[] = $max_price; }

$sql = 'SELECT * FROM rooms WHERE ' . implode(' AND ', $where) . ' ORDER BY price_per_month ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rooms = $stmt->fetchAll();
?>

<div class="container py-5">
  <h2 class="mb-4">Available Rooms</h2>

  <form class="card p-3 mb-4" method="get">
    <div class="row g-2 align-items-end">
      <div class="col-md-3"><label class="form-label small mb-1">City</label>
        <input type="text" name="city" class="form-control" value="<?= e($city) ?>" placeholder="e.g. Bangalore"></div>
      <div class="col-md-2"><label class="form-label small mb-1">Type</label>
        <select name="type" class="form-select">
          <option value="">Any</option>
          <?php foreach (['single'=>'Single','double'=>'Double','shared'=>'Shared','family'=>'Family'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $type === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="col-md-2"><label class="form-label small mb-1">For</label>
        <select name="gender" class="form-select">
          <option value="">Any</option>
          <?php foreach (['male'=>'Male','female'=>'Female','any'=>'Any'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $gender === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="col-md-2"><label class="form-label small mb-1">Max ₹/month</label>
        <input type="number" name="max_price" class="form-control" value="<?= e($max_price ?: '') ?>" placeholder="Any"></div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
        <a href="rooms.php" class="btn btn-outline-secondary">Reset</a>
      </div>
    </div>
  </form>

  <p class="text-muted"><?= count($rooms) ?> room(s) found</p>
  <div class="row g-4">
    <?php foreach ($rooms as $r): ?>
    <div class="col-md-4 col-lg-3">
      <div class="card h-100 position-relative">
        <img src="<?= e($r['image']) ?>" class="room-img" alt="<?= e($r['room_name']) ?>" onerror="this.src='assets/img/placeholder.svg'">
        <span class="badge bg-primary badge-type text-capitalize"><?= e($r['room_type']) ?></span>
        <div class="card-body d-flex flex-column">
          <h6 class="card-title mb-1"><?= e($r['room_name']) ?></h6>
          <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> <?= e($r['city']) ?></p>
          <p class="mb-2"><strong class="text-primary">₹<?= number_format($r['price_per_month']) ?></strong><span class="text-muted small">/mo</span></p>
          <span class="badge bg-light text-dark border align-self-start mb-2"><?= e($r['gender_preference']) ?> only / any</span>
          <a href="room.php?id=<?= $r['room_id'] ?>" class="btn btn-sm btn-outline-primary mt-auto">View Details</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (!$rooms): ?>
      <div class="col-12"><div class="alert alert-warning">No rooms match your filters. Try adjusting your search.</div></div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
