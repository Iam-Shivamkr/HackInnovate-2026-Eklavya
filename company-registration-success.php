<?php
session_start();
$registration = $_SESSION['company_registration_success'] ?? null;
if (!$registration) { header('Location: company-register.php'); exit; }
unset($_SESSION['company_registration_success']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Company registered | QueueFlow</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="form-page"><main class="login-wrap"><section class="panel form-card" style="text-align:center;padding:36px">
<div style="width:58px;height:58px;border-radius:50%;background:#e8eee3;color:#68745B;display:grid;place-items:center;margin:0 auto 18px;font-size:28px">✓</div>
<span class="eyebrow">REGISTRATION SUCCESSFUL</span><h1 style="font:800 32px Manrope;letter-spacing:-1.5px">Welcome to <em style="color:#D97745">QueueFlow.</em></h1>
<p class="muted">Your company account has been created successfully.</p>
<div style="background:#F4EFE5;border-radius:10px;padding:18px;margin:22px 0">
<small style="color:#77766e">YOUR COMPANY ID</small><div style="font:800 25px Manrope;color:#D97745;margin:7px 0"><?= htmlspecialchars($registration['company_code']) ?></div>
<strong><?= htmlspecialchars($registration['company_name']) ?></strong><div class="muted"><?= htmlspecialchars($registration['email']) ?></div>
</div>
<p class="muted">Save your Company ID for your records. You can now sign in using your registered email or mobile number and password.</p>
<a class="btn full" href="company-login.php">Go to company login →</a>
</section></main></body></html>