<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('super_admin');
$companies = (int)$pdo->query("SELECT COUNT(*) FROM companies WHERE deleted_at IS NULL")->fetchColumn();
$admins = (int)$pdo->query("SELECT COUNT(*) FROM admins a JOIN companies c ON c.id=a.company_id WHERE c.deleted_at IS NULL")->fetchColumn();
$tokens = (int)$pdo->query("SELECT COUNT(*) FROM tokens t JOIN companies c ON c.id=t.company_id WHERE c.deleted_at IS NULL")->fetchColumn();
$recent = $pdo->query("SELECT c.*,a.full_name admin_name FROM companies c LEFT JOIN admins a ON a.company_id=c.id WHERE c.deleted_at IS NULL ORDER BY c.created_at DESC LIMIT 6")->fetchAll();
$contactNew = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status='new'")->fetchColumn();
$contactTotal = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
page_header('Super Admin Dashboard');
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">PLATFORM CONTROL</div>
        <h1>Good day, <?= e(current_user()['name']) ?></h1>
        <p class="muted">Monitor the QueueFlow platform and manage registered organisations.</p>
    </div><a class="btn primary" href="/HackInnovate-Eklavya/superadmin/companies/create.php">+ Register company</a>
</div>
<div class="grid three stats">
    <a class="card stat stat-link" href="/HackInnovate-Eklavya/superadmin/companies/index.php"><span>Total companies ↗</span><strong><?= $companies ?></strong><small>View company directory</small></a>
    <div class="card stat"><span>Company admins</span><strong><?= $admins ?></strong><small>Across active records</small></div>
    <div class="card stat"><span>Tokens generated</span><strong><?= $tokens ?></strong><small>All companies</small></div>
</div>
<div class="grid two stats">
    <a class="card stat stat-link" href="/HackInnovate-Eklavya/superadmin/messages.php"><span>Contact messages ↗</span><strong><?= $contactTotal ?></strong><small><?= $contactNew ?> new message<?= ($contactNew === 1 ? '' : 's') ?></small></a>
</div>
<div class="card">
    <div class="section-title">
        <h2>Recently registered companies</h2><a class="btn secondary tiny" href="/HackInnovate-Eklavya/superadmin/companies/index.php">View all companies</a>
    </div><?php show_flash(); ?><div class="table-wrap">
        <table>
            <tr>
                <th>Company</th>
                <th>Company code</th>
                <th>Primary admin</th>
                <th>Status</th>
                <th>Created</th>
                <th></th>
            </tr>
            <?php foreach ($recent as $c): ?><tr>
                    <td><strong><?= e($c['company_name']) ?></strong><small><?= e($c['email']) ?></small></td>
                    <td><?= e($c['company_code']) ?></td>
                    <td><?= e($c['admin_name'] ?? '—') ?></td>
                    <td><span class="pill"><?= e($c['status']) ?></span></td>
                    <td><?= e($c['created_at']) ?></td>
                    <td><a class="btn tiny secondary" href="/HackInnovate-Eklavya/superadmin/companies/edit.php?id=<?= $c['id'] ?>">Edit</a></td>
                </tr><?php endforeach; ?>
            <?php if (!$recent): ?><tr>
                    <td colspan="6" class="empty-state">No companies have been registered yet.</td>
                </tr><?php endif; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>