<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('super_admin');
$rows = $pdo->query("SELECT c.*,a.full_name admin_name FROM companies c LEFT JOIN admins a ON a.company_id=c.id WHERE c.deleted_at IS NOT NULL ORDER BY c.deleted_at DESC")->fetchAll();
page_header('Archived Companies');
?>
<div class="page-heading">
    <div>
        <h1>Archived companies</h1>
        <p class="muted">Soft-deleted companies are retained here. Restore them or permanently remove their data.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/superadmin/companies/index.php">Company directory</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <tr>
                <th>Company</th>
                <th>Admin</th>
                <th>Archived at</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($rows as $c): ?><tr>
                    <td><strong><?= e($c['company_name']) ?></strong><small><?= e($c['company_code']) ?></small></td>
                    <td><?= e($c['admin_name'] ?? '—') ?></td>
                    <td><?= e($c['deleted_at']) ?></td>
                    <td class="actions-cell">
                        <form method="post" action="/HackInnovate-Eklavya/superadmin/companies/restore.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn tiny secondary">Restore</button></form>
                        <form method="post" action="/HackInnovate-Eklavya/superadmin/companies/purge.php" onsubmit="return confirm('Permanently delete this company and ALL its staff, departments, counters and queue records? This cannot be undone.')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn tiny danger">Delete permanently</button></form>
                    </td>
                </tr><?php endforeach; ?>
            <?php if (!$rows): ?><tr>
                    <td colspan="4" class="empty-state">No archived companies.</td>
                </tr><?php endif; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>