<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('super_admin');
$rows = $pdo->query("SELECT c.*,a.full_name admin_name,a.email admin_email FROM companies c LEFT JOIN admins a ON a.company_id=c.id WHERE c.deleted_at IS NULL ORDER BY c.created_at DESC")->fetchAll();
page_header('Companies');
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">PLATFORM DIRECTORY</div>
        <h1>Companies</h1>
        <p class="muted">View, edit, activate or archive registered companies.</p>
    </div>
    <div class="actions"><a class="btn secondary" href="/HackInnovate-Eklavya/superadmin/companies/archived.php">Archived companies</a><a class="btn primary" href="/HackInnovate-Eklavya/superadmin/companies/create.php">+ Create company</a></div>
</div>
<div class="card"><?php show_flash(); ?><div class="table-wrap">
        <table>
            <tr>
                <th>Company</th>
                <th>Admin</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($rows as $c): ?><tr>
                    <td><strong><?= e($c['company_name']) ?></strong><small><?= e($c['company_code']) ?> · <?= e($c['email']) ?></small></td>
                    <td><?= e($c['admin_name'] ?? '—') ?><small><?= e($c['admin_email'] ?? '') ?></small></td>
                    <td><span class="pill"><?= e($c['status']) ?></span></td>
                    <td><?= e($c['created_at']) ?></td>
                    <td class="actions-cell"><a class="btn tiny secondary" href="/HackInnovate-Eklavya/superadmin/companies/edit.php?id=<?= $c['id'] ?>">Edit</a>
                        <form method="post" action="/HackInnovate-Eklavya/superadmin/companies/status.php" class="action-form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $c['id'] ?>"><select name="status">
                                <option value="active" <?= $c['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $c['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                <option value="suspended" <?= $c['status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                            </select><button class="btn tiny secondary">Save</button></form>
                        <form method="post" action="/HackInnovate-Eklavya/superadmin/companies/delete.php" onsubmit="return confirm('Soft delete this company? Its data will be retained but the company will be hidden and logins disabled.')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn tiny danger">Soft delete</button></form>
                    </td>
                </tr><?php endforeach; ?>
            <?php if (!$rows): ?><tr>
                    <td colspan="5" class="empty-state">No companies found.</td>
                </tr><?php endif; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>