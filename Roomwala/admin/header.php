<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'Admin') ?> - Roomwala Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background:#f1f3f9; }
  .sidebar { min-height:100vh; background:#1e1b4b; }
  .sidebar a { color:#c7d2fe; text-decoration:none; display:block; padding:.6rem 1rem; border-radius:.5rem; }
  .sidebar a:hover, .sidebar a.active { background:#4f46e5; color:#fff; }
  .card { border:none; box-shadow:0 2px 10px rgba(0,0,0,.05); border-radius:.8rem; }
</style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <nav class="col-md-2 sidebar p-3">
      <h5 class="text-white px-2 mb-4"><i class="bi bi-house-heart-fill"></i> Roomwala</h5>
      <a href="index.php" class="<?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="rooms.php" class="<?= basename($_SERVER['PHP_SELF'])==='rooms.php'||basename($_SERVER['PHP_SELF'])==='room_form.php'?'active':'' ?>"><i class="bi bi-door-open"></i> Rooms</a>
      <a href="bookings.php" class="<?= basename($_SERVER['PHP_SELF'])==='bookings.php'?'active':'' ?>"><i class="bi bi-journal-text"></i> Bookings</a>
      <a href="users.php" class="<?= basename($_SERVER['PHP_SELF'])==='users.php'?'active':'' ?>"><i class="bi bi-people"></i> Users</a>
      <hr class="border-secondary">
      <a href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
      <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
    <main class="col-md-10 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><?= e($page_title ?? 'Dashboard') ?></h4>
        <span class="text-muted small">Logged in as <strong><?= e($_SESSION['admin_name']) ?></strong></span>
      </div>
      <?php if (!empty($_SESSION['admin_flash'])): ?>
        <div class="alert alert-<?= $_SESSION['admin_flash_type'] ?? 'success' ?> alert-dismissible fade show">
          <?= e($_SESSION['admin_flash']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['admin_flash'], $_SESSION['admin_flash_type']); ?>
      <?php endif; ?>
