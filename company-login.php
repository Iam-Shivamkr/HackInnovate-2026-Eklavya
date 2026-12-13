<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config/database.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim((string)($_POST['identity'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $stmt = $pdo->prepare(
        "SELECT id, company_code, company_name, email, mobile, password_hash, status
         FROM companies WHERE email = ? OR mobile = ? LIMIT 1"
    );
    $stmt->execute([$identity, $identity]);
    $company = $stmt->fetch();

    if ($company && $company['status'] === 'active' && password_verify($password, $company['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['company_id'] = (int)$company['id'];
        $_SESSION['company_code'] = $company['company_code'];
        $_SESSION['company_name'] = $company['company_name'];
        $_SESSION['company_role'] = 'company_admin';
        header('Location: company/dashboard.php');
        exit;
    }
    $error = ($company && $company['status'] !== 'active')
        ? 'This company account is not currently active. Please contact the platform administrator.'
        : 'Invalid email/mobile number or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Company Login | QueueFlow</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="form-page"><header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a><a href="company-register.php" class="text-link">Register company →</a></header>
<main class="login-wrap"><form class="panel form-card" method="post"><span class="eyebrow">COMPANY WORKSPACE</span><h1 style="font:800 39px Manrope;letter-spacing:-2px">Company <em style="color:#D97745">login.</em></h1><p class="muted">Sign in with the business email or mobile number used during registration.</p><?php if($error): ?><div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?><label>Email address or mobile number<input name="identity" required autocomplete="username" value="<?= htmlspecialchars($_POST['identity'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn full" type="submit">Sign in to company dashboard →</button><p class="tiny muted center">Not registered yet? <a href="company-register.php" style="color:#D97745;font-weight:700">Create a company account</a></p></form></main></body></html>