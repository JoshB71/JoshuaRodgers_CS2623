<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
