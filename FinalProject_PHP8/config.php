<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
$hostName = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : 'localhost';
$localEnv = ($hostName === 'localhost' || strpos($hostName, 'localhost:') === 0 || $hostName === '127.0.0.1');
$db = array('host'=>'localhost','name'=>'cs2623_final','user'=>'root','pass'=>'');
if (!$localEnv) {
    if (!is_file(__DIR__ . '/db_credentials.php')) {
        error_log('Missing db_credentials.php on Apollo');
        die('Database unavailable. Please try again later.');
    }
    $db = require __DIR__ . '/db_credentials.php';
}
try {
    $pdo = new PDO('mysql:host=' . $db['host'] . ';dbname=' . $db['name'] . ';charset=utf8mb4', $db['user'], $db['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database unavailable. Please try again later.');
}
