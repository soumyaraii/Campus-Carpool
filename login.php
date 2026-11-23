<?php
require_once __DIR__ . '/config/config.php';
if (!empty($_SESSION['user_id'])) { header('Location: ' . BASE_URL . '/dashboard.php'); exit; }
$pageTitle = 'Log in';
require __DIR__ . '/includes/navbar.php';
?>
<section class="auth-section"><div class="auth-aside"><span class="eyebrow light-eyebrow">WELCOME BACK</span><h1>Your next<br>ride is <em>waiting.</em></h1><p>Log in to manage your rides, bookings and campus connections.</p><div class="auth-aside-art">✦</div></div>
<div class="auth-form-wrap"><form id="loginForm" class="form-card"><span class="eyebrow">GOOD TO SEE YOU</span><h2>Welcome back</h2><p class="muted">Enter your account details to continue.</p><div id="formMessage"></div>
<label class="form-label">Email address</label><input class="form-control" type="email" name="email" required placeholder="you@example.com">
<label class="form-label">Password</label><input class="form-control" type="password" name="password" required placeholder="Your password">
<button class="btn btn-primary w-100 mt-3" type="submit">Log in →</button><p class="form-switch-text">New to CampusCarpool? <a href="<?= BASE_URL ?>/register.php">Create an account</a></p></form></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
