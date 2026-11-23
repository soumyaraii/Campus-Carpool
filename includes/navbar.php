<?php
require_once __DIR__ . '/../config/config.php';
$isLoggedIn = !empty($_SESSION['user_id']);
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | CampusCarpool</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav">
  <div class="container">
    <a class="navbar-brand brand" href="<?= BASE_URL ?>/"><span class="brand-mark">C</span> CampusCarpool</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <?php if ($isLoggedIn): ?>
          <a class="nav-link" href="<?= BASE_URL ?>/dashboard.php">Dashboard</a>
          <a class="nav-link" href="<?= BASE_URL ?>/find-ride.php">Find rides</a>
          <a class="nav-link" href="<?= BASE_URL ?>/offer-ride.php">Offer a ride</a>
          <a class="nav-link" href="<?= BASE_URL ?>/my-bookings.php">My bookings</a>
          <a class="btn btn-primary-soft ms-lg-2" href="<?= BASE_URL ?>/profile.php">My profile</a>
          <a class="nav-link" href="<?= BASE_URL ?>/api/auth/logout.php">Logout</a>
        <?php else: ?>
          <a class="nav-link" href="<?= BASE_URL ?>/index.php#how-it-works">How it works</a>
          <a class="nav-link" href="<?= BASE_URL ?>/login.php">Log in</a>
          <a class="btn btn-primary ms-lg-2" href="<?= BASE_URL ?>/register.php">Get started</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main>
