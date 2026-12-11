<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$b = $stmt->fetch();

if (!$b) { flash('error', 'Booking not found.'); redirect('my_bookings.php'); }
if (!in_array($b['status'], ['pending', 'confirmed'])) {
    flash('error', 'This booking cannot be cancelled.');
    redirect('my_bookings.php');
}

// Only allow cancellation before check-in
if (strtotime($b['check_in']) <= strtotime('today')) {
    flash('error', 'Bookings cannot be cancelled on or after the check-in date.');
    redirect('my_bookings.php');
}

$pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = ?")->execute([$id]);
$pdo->prepare("UPDATE payments SET payment_status = 'refunded' WHERE booking_id = ? AND payment_status = 'paid'")->execute([$id]);
flash('success', 'Booking #' . $id . ' has been cancelled.');
redirect('my_bookings.php');
