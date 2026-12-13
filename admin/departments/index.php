<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$u = require_role('admin');
$cid = (int)$u['company_id'];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $n = trim($_POST['department_name'] ?? '');
    $d = trim($_POST['description'] ?? '');
    if ($n) {
        try {
            $s = $pdo->prepare("INSERT INTO departments(company_id,department_name,description) VALUES(?,?,?)");
            $s->execute([$cid, $n, $d]);
            $msg = 'Department created.';
        } catch (Throwable $e) {
            $msg = 'Department already exists or could not be created.';
        }
    }
}
$s = $pdo->prepare("SELECT * FROM departments WHERE company_id=? ORDER BY id DESC");
$s->execute([$cid]);
$rows = $s->fetchAll();
page_header('Departments');
?>
<div class="page-heading">
    <div>
        <h1>Departments</h1>
        <p class="muted">Create the services customers can join.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/admin/dashboard.php">Dashboard</a>
</div>
<form class="card inline-form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input name="department_name" placeholder="Department name" required><input name="description" placeholder="Short description"><button class="btn primary">Add department</button></form>
<?php if ($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<div class="card"><?php show_flash(); ?><div class="table-wrap">
        <table>
            <tr>
                <th>Department</th>
                <th>Description</th>
                <th>Status</th>
                <th>Control</th>
            </tr><?php foreach ($rows as $r): ?><tr>
                    <td><?= e($r['department_name']) ?></td>
                    <td><?= e($r['description']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td>
                        <form method="post" action="/HackInnovate-Eklavya/admin/departments/toggle.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="status" value="<?= $r['status'] === 'active' ? 'inactive' : 'active' ?>"><button class="btn tiny secondary"><?= $r['status'] === 'active' ? 'Deactivate' : 'Activate' ?></button></form>
                    </td>
                </tr><?php endforeach; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>