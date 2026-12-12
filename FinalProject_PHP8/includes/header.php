<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$pageTitle = isset($pageTitle) ? $pageTitle : 'Task Tracker';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo h($pageTitle); ?> | Task Tracker</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header"><div class="wrap header-row">
  <a class="brand" href="index.php">Task Tracker</a>
  <nav aria-label="Main navigation">
  <?php if (isset($_SESSION['user_id'])): ?>
    <a href="dashboard.php">Dashboard</a>
    <a href="task_add.php">Add task</a>
    <form class="inline" action="logout.php" method="post"><input type="hidden" name="csrf" value="<?php echo h(csrf_token()); ?>"><button type="submit" class="nav-button">Log out</button></form>
  <?php else: ?>
    <a href="login.php">Log in</a><a href="register.php">Register</a>
  <?php endif; ?>
  </nav>
</div></header>
<main class="wrap"><h1><?php echo h($pageTitle); ?></h1>
