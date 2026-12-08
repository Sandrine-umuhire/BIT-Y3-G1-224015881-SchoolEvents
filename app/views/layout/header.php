<?php $user = current_user(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf" content="<?= e(csrf_token()) ?>">
  <title><?= e(APP_NAME) ?> - School Event Management</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-bar">
    <a class="brand" href="<?= e(url('home/index')) ?>">&#127891; <?= e(APP_NAME) ?></a>
    <button class="nav-toggle" id="navToggle" aria-label="Menu" aria-expanded="false">&#9776;</button>
    <nav id="mainNav" class="main-nav">
      <a href="<?= e(url('home/index')) ?>">Home</a>
      <a href="<?= e(url('events/index')) ?>">Events</a>
      <a href="<?= e(url('schools/index')) ?>">Schools</a>
      <?php if ($user): ?>
        <?php if (can_rsvp()): ?><a href="<?= e(url('rsvps/mine')) ?>">My Schedule</a><?php endif; ?>
        <?php if ($user['role'] === 'admin'): ?>
          <a href="<?= e(url('users/index')) ?>">Users</a>
        <?php endif; ?>
        <?php if (can_manage()): ?><a href="<?= e(url('rsvps/index')) ?>">RSVPs</a><?php endif; ?>
        <a href="<?= e(url('auth/profile')) ?>"><?= e($user['username']) ?> <span class="badge"><?= e($user['role']) ?></span></a>
        <form method="post" action="<?= e(url('auth/logout')) ?>" class="inline">
          <?= csrf_field() ?>
          <button class="btn btn-small btn-outline" type="submit">Logout</button>
        </form>
      <?php else: ?>
        <a href="<?= e(url('auth/login')) ?>">Login</a>
        <a class="btn btn-small" href="<?= e(url('auth/register')) ?>">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
  <?php foreach (pull_flash() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>" role="alert"><?= e($f['msg']) ?></div>
  <?php endforeach; ?>
