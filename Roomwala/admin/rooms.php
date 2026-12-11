<?php
$page_title = 'Manage Rooms';
require_once __DIR__ . '/header.php';

if (isset($_GET['delete'])) {
    $del = (int)$_GET['delete'];
    try {
        $pdo->prepare('DELETE FROM rooms WHERE room_id = ?')->execute([$del]);
        $_SESSION['admin_flash'] = 'Room deleted.';
    } catch (PDOException $ex) {
        $_SESSION['admin_flash'] = 'Cannot delete: room has bookings.';
        $_SESSION['admin_flash_type'] = 'danger';
    }
    header('Location: rooms.php'); exit;
}

$rooms = $pdo->query('SELECT r.*, (SELECT COUNT(*) FROM bookings b WHERE b.room_id=r.room_id AND b.status IN ("pending","confirmed")) AS active_bookings FROM rooms r ORDER BY r.created_at DESC')->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <p class="text-muted mb-0"><?= count($rooms) ?> rooms</p>
  <a href="room_form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Room</a>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th></th><th>Name</th><th>Type</th><th>City</th><th>Price/mo</th><th>Units</th><th>Active Bookings</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rooms as $r): ?>
        <tr>
          <td><img src="<?= e($r['image']) ?>" style="width:60px;height:45px;object-fit:cover;border-radius:6px" onerror="this.src='../assets/img/placeholder.svg'"></td>
          <td><strong><?= e($r['room_name']) ?></strong><br><small class="text-muted"><?= e($r['address']) ?></small></td>
          <td class="text-capitalize"><?= e($r['room_type']) ?></td>
          <td><?= e($r['city']) ?></td>
          <td>₹<?= number_format($r['price_per_month']) ?></td>
          <td><?= $r['total_units'] ?></td>
          <td><?= $r['active_bookings'] ?></td>
          <td>
            <span class="badge bg-<?= match($r['status']){'available'=>'success','booked'=>'warning text-dark','maintenance'=>'secondary'} ?>"><?= ucfirst($r['status']) ?></span>
          </td>
          <td class="text-nowrap">
            <a href="room_form.php?id=<?= $r['room_id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
            <a href="rooms.php?delete=<?= $r['room_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this room?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rooms): ?><tr><td colspan="9" class="text-center text-muted py-4">No rooms yet. Add your first room.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
