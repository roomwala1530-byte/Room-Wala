<?php
session_start();
require_once __DIR__ . '/../config/db.php';

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user() {
    global $pdo;
    if (!is_logged_in()) return null;
    static $user = null;
    if ($user === null) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}

function is_admin() {
    return isset($_SESSION['admin_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        header('Location: admin/login.php');
        exit;
    }
}

function flash($key, $msg = null) {
    if ($msg !== null) {
        $_SESSION['flash'][$key] = $msg;
    } elseif (isset($_SESSION['flash'][$key])) {
        $m = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    return null;
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Rooms occupied during a date range (excluding cancelled/completed-history bookings)
function room_available($room_id, $check_in, $check_out, $exclude_booking_id = null) {
    global $pdo;
    $sql = 'SELECT COUNT(*) FROM bookings
            WHERE room_id = ? AND status IN (\'pending\',\'confirmed\')
            AND check_in < ? AND check_out > ?';
    $params = [$room_id, $check_out, $check_in];
    if ($exclude_booking_id) {
        $sql .= ' AND booking_id != ?';
        $params[] = $exclude_booking_id;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn() == 0;
}

function booking_total($room, $check_in, $check_out) {
    // rent for the number of months touched by the stay (min 1)
    $months = max(1, (int)ceil((strtotime($check_out) - strtotime($check_in)) / (30 * 86400)));
    return [
        'rent' => round($room['price_per_month'] * $months, 2),
        'deposit' => $room['deposit'],
        'total' => round($room['price_per_month'] * $months + $room['deposit'], 2),
        'months' => $months,
    ];
}
