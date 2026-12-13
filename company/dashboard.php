<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['company_id']) || ($_SESSION['company_role'] ?? '') !== 'company_admin') {
    header('Location: ../company-login.php');
    exit;
}
require_once __DIR__ . '/../config/database.php';
$stmt = $pdo->prepare('SELECT company_code, company_name, owner_name, email, business_type, status, created_at FROM companies WHERE id = ? LIMIT 1');
$stmt->execute([(int)$_SESSION['company_id']]);
$company = $stmt->fetch();
if (!$company || $company['status'] !== 'active') {
    $_SESSION = [];
    session_destroy();
    header('Location: ../company-login.php');
    exit;
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Company Dashboard | QueueFlow</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><header class="site-header"><a class="brand" href="../index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a><a class="text-link" href="../logout.php">Log out</a></header>
<main class="dashboard wrap"><span class="eyebrow">COMPANY WORKSPACE</span><h1>Welcome, <?= htmlspecialchars($company['company_name'], ENT_QUOTES, 'UTF-8') ?></h1><section class="panel" style="padding:24px;margin:25px 0"><span class="eyebrow">YOUR COMPANY ID</span><h2 style="font:800 27px Manrope;color:#D97745;margin:8px 0"><?= htmlspecialchars($company['company_code'], ENT_QUOTES, 'UTF-8') ?></h2><p class="muted">This is your unique QueueFlow organization identifier.</p><div class="detail-grid"><span>Owner / Admin<strong><?= htmlspecialchars($company['owner_name'], ENT_QUOTES, 'UTF-8') ?></strong></span><span>Business type<strong><?= htmlspecialchars($company['business_type'], ENT_QUOTES, 'UTF-8') ?></strong></span><span>Email<strong><?= htmlspecialchars($company['email'], ENT_QUOTES, 'UTF-8') ?></strong></span><span>Account status<strong><?= htmlspecialchars(ucfirst($company['status']), ENT_QUOTES, 'UTF-8') ?></strong></span></div></section><div class="panel" style="padding:24px"><h2 style="font:700 20px Manrope">Next: Set up your organization</h2><p class="muted">Department, counter, staff and company-specific queue management modules are the next development phase.</p></div></main></body></html>