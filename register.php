<?php
require_once __DIR__ . '/config/config.php';
if (!empty($_SESSION['user_id'])) { header('Location: ' . BASE_URL . '/dashboard.php'); exit; }
$pageTitle = 'Create your account';
require __DIR__ . '/includes/navbar.php';
?>
<section class="auth-section"><div class="auth-aside"><span class="eyebrow light-eyebrow">YOUR CAMPUS, CONNECTED</span><h1>Make the<br>journey <em>together.</em></h1><p>Join fellow students and find a better way to get where you're going.</p><div class="auth-aside-art">🚙</div></div>
<div class="auth-form-wrap"><form id="registerForm" class="form-card"><span class="eyebrow">GET STARTED</span><h2>Create account</h2><p class="muted">Use your details to join the campus community.</p><div id="formMessage"></div>
<label class="form-label">Full name</label><input class="form-control" name="name" required maxlength="100" placeholder="Your name">
<label class="form-label">College email</label><input class="form-control" type="email" name="email" required placeholder="you@example.com">
<div class="row"><div class="col-6"><label class="form-label">Branch</label><input class="form-control" name="branch" placeholder="e.g. IT"></div><div class="col-6"><label class="form-label">Year</label><select class="form-select" name="year"><option value="">Select</option><option>1</option><option>2</option><option>3</option><option>4</option></select></div></div>
<div class="row"><div class="col-6"><label class="form-label">Gender</label><select class="form-select" name="gender" required><option value="">Select</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div><div class="col-6"><label class="form-label">Mobile number</label><input class="form-control" name="phone" type="tel" inputmode="tel" required minlength="10" maxlength="20" pattern="[0-9+\s\-\(\)\.]{10,20}" title="Enter a valid mobile number (10 to 15 digits)" placeholder="e.g. 9876543210"></div></div>
<label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="8" required placeholder="At least 8 characters">
<button class="btn btn-primary w-100 mt-3" type="submit">Create account →</button><p class="form-switch-text">Already a member? <a href="<?= BASE_URL ?>/login.php">Log in</a></p></form></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>