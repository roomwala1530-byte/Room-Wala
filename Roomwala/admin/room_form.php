<?php
require_once __DIR__ . '/header.php';

$id = (int)($_GET['id'] ?? 0);
$room = ['room_name'=>'','room_type'=>'single','price_per_month'=>'','deposit'=>'0','gender_preference'=>'any',
         'address'=>'','city'=>'','amenities'=>'','description'=>'','total_units'=>'1','image'=>'assets/img/placeholder.svg','status'=>'available'];
$edit = false;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM rooms WHERE room_id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) { $room = $found; $edit = true; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room = array_merge($room, [
        'room_name' => trim($_POST['room_name'] ?? ''),
        'room_type' => $_POST['room_type'] ?? 'single',
        'price_per_month' => (float)($_POST['price_per_month'] ?? 0),
        'deposit' => (float)($_POST['deposit'] ?? 0),
        'gender_preference' => $_POST['gender_preference'] ?? 'any',
        'address' => trim($_POST['address'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'amenities' => trim($_POST['amenities'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'total_units' => (int)($_POST['total_units'] ?? 1),
        'image' => trim($_POST['image'] ?? $room['image']),
        'status' => $_POST['status'] ?? 'available',
    ]);
    if ($room['room_name'] === '' || $room['price_per_month'] <= 0 || $room['city'] === '') {
        $errors[] = 'Name, city and a valid price are required.';
    }
    if (!$errors) {
        if ($edit) {
            $pdo->prepare('UPDATE rooms SET room_name=?,room_type=?,price_per_month=?,deposit=?,gender_preference=?,address=?,city=?,amenities=?,description=?,total_units=?,image=?,status=? WHERE room_id=?')
                ->execute([$room['room_name'],$room['room_type'],$room['price_per_month'],$room['deposit'],$room['gender_preference'],$room['address'],$room['city'],$room['amenities'],$room['description'],$room['total_units'],$room['image'],$room['status'],$id]);
            $_SESSION['admin_flash'] = 'Room updated.';
        } else {
            $pdo->prepare('INSERT INTO rooms (room_name,room_type,price_per_month,deposit,gender_preference,address,city,amenities,description,total_units,image,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$room['room_name'],$room['room_type'],$room['price_per_month'],$room['deposit'],$room['gender_preference'],$room['address'],$room['city'],$room['amenities'],$room['description'],$room['total_units'],$room['image'],$room['status']]);
            $_SESSION['admin_flash'] = 'Room added.';
        }
        header('Location: rooms.php'); exit;
    }
}
$page_title = ($edit ? 'Edit' : 'Add') . ' Room';
?>
<form method="post" class="col-lg-8">
  <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
  <div class="card"><div class="card-body">
    <div class="row g-3">
      <div class="col-md-8"><label class="form-label">Room Name *</label>
        <input type="text" name="room_name" class="form-control" value="<?= e($room['room_name']) ?>" required></div>
      <div class="col-md-4"><label class="form-label">Type</label>
        <select name="room_type" class="form-select">
          <?php foreach (['single'=>'Single','double'=>'Double','shared'=>'Shared','family'=>'Family'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $room['room_type']===$k?'selected':'' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="col-md-4"><label class="form-label">Price / Month (₹) *</label>
        <input type="number" step="0.01" min="0" name="price_per_month" class="form-control" value="<?= e($room['price_per_month']) ?>" required></div>
      <div class="col-md-4"><label class="form-label">Deposit (₹)</label>
        <input type="number" step="0.01" min="0" name="deposit" class="form-control" value="<?= e($room['deposit']) ?>"></div>
      <div class="col-md-4"><label class="form-label">Total Units</label>
        <input type="number" min="1" name="total_units" class="form-control" value="<?= e($room['total_units']) ?>"></div>
      <div class="col-md-4"><label class="form-label">Gender Preference</label>
        <select name="gender_preference" class="form-select">
          <?php foreach (['any'=>'Any','male'=>'Male','female'=>'Female','co-ed'=>'Co-ed'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $room['gender_preference']===$k?'selected':'' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="col-md-6"><label class="form-label">City *</label>
        <input type="text" name="city" class="form-control" value="<?= e($room['city']) ?>" required></div>
      <div class="col-md-6"><label class="form-label">Address</label>
        <input type="text" name="address" class="form-control" value="<?= e($room['address']) ?>"></div>
      <div class="col-12"><label class="form-label">Amenities (comma separated)</label>
        <input type="text" name="amenities" class="form-control" value="<?= e($room['amenities']) ?>" placeholder="WiFi, AC, Food, CCTV"></div>
      <div class="col-12"><label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= e($room['description']) ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Image Path</label>
        <input type="text" name="image" class="form-control" value="<?= e($room['image']) ?>"></div>
      <div class="col-md-6"><label class="form-label">Status</label>
        <select name="status" class="form-select">
          <?php foreach (['available'=>'Available','booked'=>'Booked','maintenance'=>'Maintenance'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $room['status']===$k?'selected':'' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select></div>
    </div>
  </div>
  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary"><?= $edit ? 'Update Room' : 'Add Room' ?></button>
    <a href="rooms.php" class="btn btn-outline-secondary">Cancel</a>
  </div>
  </div></div>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>
