<?php
require_once __DIR__ . '/includes/functions.php';
unset($_SESSION['user_id']);
$_SESSION['flash']['info'] = 'You have been logged out.';
redirect('index.php');
