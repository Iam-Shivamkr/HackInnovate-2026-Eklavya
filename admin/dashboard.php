<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = require_role('admin');
$cid = (int)$u['company_id'];
$q = $pdo->prepare("SELECT COUNT(*) FROM staff WHERE company_id=?");
$q->execute([$cid]);
$staffCount = (int)$q->fetchColumn();
$q = $pdo->prepare("SELECT COUNT(*) FROM departments WHERE company_id=? AND status='active'");
$q->execute([$cid]);
$deptCount = (int)$q->fetchColumn();
$q = $pdo->prepare("SELECT COUNT(*) FROM tokens WHERE company_id=? AND status IN ('pending','called','serving')");
$q->execute([$cid]);
$active = (int)$q->fetchColumn();
page_header('Company Admin Dashboard');
?>
<div class="page-heading">
    <div>
        <div class="eyebrow"><?= e($u['company_name']) ?></div>
        <h1>Company dashboard</h1>
        <p class="muted">Manage your service operations.</p>
    </div>
</div>
<div class="grid three stats">
    <div class="card stat"><span>Active queue</span><strong><?= $active ?></strong></div>
    <div class="card stat"><span>Departments</span><strong><?= $deptCount ?></strong></div>
    <div class="card stat"><span>Staff members</span><strong><?= $staffCount ?></strong></div>
</div>
<div class="grid three">
    <a class="card link-card" href="/HackInnovate-Eklavya/admin/departments/index.php">
        <div class="icon">↗</div>
        <h3>Departments</h3>
        <p>Create and manage service departments.</p>
    </a>
    <a class="card link-card" href="/HackInnovate-Eklavya/admin/counters/index.php">
        <div class="icon">▦</div>
        <h3>Counters</h3>
        <p>Configure counters for each department.</p>
    </a>
    <a class="card link-card" href="/HackInnovate-Eklavya/admin/staff/index.php">
        <div class="icon">♙</div>
        <h3>Staff accounts</h3>
        <p>Create staff logins and assign counters.</p>
    </a>
    <a class="card link-card" href="/HackInnovate-Eklavya/admin/reports.php">
        <div class="icon">▤</div>
        <h3>Reports</h3>
        <p>View today’s token and department statistics.</p>
    </a>
    <a class="card link-card" href="/HackInnovate-Eklavya/admin/settings.php">
        <div class="icon">⚙</div>
        <h3>Company settings</h3>
        <p>Configure token prefix and service-time estimates.</p>
    </a>
    <a class="card link-card" href="/HackInnovate-Eklavya/admin/queue.php">
        <div class="icon">☷</div>
        <h3>Queue operations</h3>
        <p>View, skip, cancel and reorder tokens.</p>
    </a>
</div>
<?php page_footer(); ?>