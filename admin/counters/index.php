<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$u = require_role('admin');
$cid = (int)$u['company_id'];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $dept = (int)($_POST['department_id'] ?? 0);
    $name = trim($_POST['counter_name'] ?? '');
    $code = strtoupper(trim($_POST['counter_code'] ?? ''));
    $s = $pdo->prepare("SELECT id FROM departments WHERE id=? AND company_id=? AND status='active'");
    $s->execute([$dept, $cid]);
    if ($s->fetch() && $name && $code) {
        try {
            $q = $pdo->prepare("INSERT INTO counters(company_id,department_id,counter_name,counter_code) VALUES(?,?,?,?)");
            $q->execute([$cid, $dept, $name, $code]);
            $msg = 'Counter created.';
        } catch (Throwable $e) {
            $msg = 'Counter code already exists or could not be created.';
        }
    } else $msg = 'Select a valid department and enter counter details.';
}
$d = $pdo->prepare("SELECT id,department_name FROM departments WHERE company_id=? AND status='active'");
$d->execute([$cid]);
$departments = $d->fetchAll();
$s = $pdo->prepare("SELECT c.*,d.department_name FROM counters c JOIN departments d ON d.id=c.department_id WHERE c.company_id=? ORDER BY c.id DESC");
$s->execute([$cid]);
$rows = $s->fetchAll();
page_header('Counters');
?>
<div class="page-heading">
    <div>
        <h1>Service counters</h1>
        <p class="muted">Counters are automatically assigned to new tokens.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/admin/dashboard.php">Dashboard</a>
</div>
<form class="card inline-form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><select name="department_id" required>
        <option value="">Department</option><?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?>
    </select><input name="counter_name" placeholder="Counter name" required><input name="counter_code" placeholder="Code e.g. GEN-02" required><button class="btn primary">Add counter</button></form>
<?php if ($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<div class="card"><?php show_flash(); ?><div class="table-wrap">
        <table>
            <tr>
                <th>Counter</th>
                <th>Code</th>
                <th>Department</th>
                <th>Status</th>
                <th>Control</th>
            </tr><?php foreach ($rows as $r): ?><tr>
                    <td><?= e($r['counter_name']) ?></td>
                    <td><?= e($r['counter_code']) ?></td>
                    <td><?= e($r['department_name']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td>
                        <form method="post" action="/HackInnovate-Eklavya/admin/counters/toggle.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><select name="status">
                                <option value="active" <?= $r['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $r['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                <option value="closed" <?= $r['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                            </select><button class="btn tiny secondary">Save</button></form>
                    </td>
                </tr><?php endforeach; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>