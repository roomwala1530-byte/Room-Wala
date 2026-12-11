<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? 'Roomwala - PG & Rental Room Booking';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: #f4f6fb; font-family: 'Segoe UI', system-ui, sans-serif; }
  .navbar-brand { font-weight: 700; color: #4f46e5 !important; }
  .hero { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff; padding: 5rem 0; }
  .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,.06); border-radius: .9rem; }
  .room-img { height: 200px; object-fit: cover; border-radius: .9rem .9rem 0 0; width: 100%; }
  .badge-type { position: absolute; top: 12px; left: 12px; }
  .amenity-chip { font-size: .78rem; }
  footer { background: #1e1b4b; color: #c7d2fe; margin-top: 4rem; padding: 2.5rem 0 1.5rem; }
  .flash-msg { position: fixed; top: 80px; right: 20px; z-index: 2000; min-width: 280px; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-house-heart-fill"></i> Roomwala</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto ms-lg-3">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
      <ul class="navbar-nav">
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="my_bookings.php"><i class="bi bi-journal-text"></i> My Bookings</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> <?= e($user['name']) ?></a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="profile.php">Profile</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-sm ms-lg-2 my-1" href="register.php">Sign Up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<?php
$flashes = $_SESSION['flash'] ?? [];
foreach (['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $k => $cls) {
    if (!empty($flashes[$k])) {
        echo '<div class="flash-msg alert alert-' . $cls . ' alert-dismissible fade show shadow">'
           . e($flashes[$k]) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['flash'][$k]);
    }
}
?>
<main>
