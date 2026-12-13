<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = require_role('admin');
$cid = (int)$u['company_id'];
$q = $pdo->prepare("SELECT COUNT(*) total, SUM(status='pending') pending, SUM(status='called') called, SUM(status='serving') serving, SUM(status='completed') completed, SUM(status='skipped') skipped, SUM(status='cancelled') cancelled, SUM(status='no_show') no_show FROM tokens WHERE company_id=? AND DATE(created_at)=CURDATE()");
$q->execute([$cid]);
$today = $q->fetch();
$q = $pdo->prepare("SELECT d.department_name,COUNT(t.id) total,SUM(t.status='completed') completed,SUM(t.status IN ('pending','called','serving')) active FROM departments d LEFT JOIN tokens t ON t.department_id=d.id AND DATE(t.created_at)=CURDATE() WHERE d.company_id=? GROUP BY d.id ORDER BY d.department_name");
$q->execute([$cid]);
$departments = $q->fetchAll();
page_header('Queue Reports');
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">ANALYTICS</div>
        <h1>Daily queue report</h1>
        <p class="muted">Today's activity for <?= e($u['company_name']) ?>.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/admin/dashboard.php">Dashboard</a>
</div>
<div class="grid three stats"><?php foreach (['total' => 'Total tokens', 'pending' => 'Pending', 'called' => 'Called', 'serving' => 'Serving', 'completed' => 'Completed', 'skipped' => 'Skipped', 'cancelled' => 'Cancelled', 'no_show' => 'No-show'] as $k => $label): ?><div class="card stat"><span><?= e($label) ?></span><strong><?= number_format((int)($today[$k] ?? 0)) ?></strong></div><?php endforeach; ?></div>
<div class="card">
    <h2>Department performance</h2>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Department</th>
                <th>Total tokens</th>
                <th>Completed</th>
                <th>Active</th>
            </tr><?php foreach ($departments as $d): ?><tr>
                    <td><?= e($d['department_name']) ?></td>
                    <td><?= $d['total'] ?></td>
                    <td><?= $d['completed'] ?? 0 ?></td>
                    <td><?= $d['active'] ?? 0 ?></td>
                </tr><?php endforeach; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>