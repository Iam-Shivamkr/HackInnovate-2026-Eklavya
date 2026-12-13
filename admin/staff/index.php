<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$u = require_role('admin');
$cid = (int)$u['company_id'];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $dept = (int)($_POST['department_id'] ?? 0);
    $counter = (int)($_POST['counter_id'] ?? 0);
    $pass = $_POST['password'] ?? '';
    $v = $pdo->prepare("SELECT c.id FROM counters c JOIN departments d ON d.id=c.department_id WHERE c.id=? AND c.department_id=? AND c.company_id=?");
    $v->execute([$counter, $dept, $cid]);
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($pass) >= 8 && $v->fetch()) {
        try {
            $s = $pdo->prepare("INSERT INTO staff(company_id,department_id,counter_id,full_name,email,mobile,password_hash) VALUES(?,?,?,?,?,?,?)");
            $s->execute([$cid, $dept, $counter, $name, $email, $mobile, password_hash($pass, PASSWORD_DEFAULT)]);
            $msg = 'Staff account created.';
        } catch (Throwable $e) {
            $msg = 'Email already exists or staff could not be created.';
        }
    } else $msg = 'Enter valid details and select a counter belonging to this company.';
}
$d = $pdo->prepare("SELECT id,department_name FROM departments WHERE company_id=?");
$d->execute([$cid]);
$deps = $d->fetchAll();
$s = $pdo->prepare("SELECT s.*,d.department_name,c.counter_name FROM staff s LEFT JOIN departments d ON d.id=s.department_id LEFT JOIN counters c ON c.id=s.counter_id WHERE s.company_id=? ORDER BY s.id DESC");
$s->execute([$cid]);
$rows = $s->fetchAll();
page_header('Staff Management');
?>
<div class="page-heading">
    <div>
        <h1>Staff management</h1>
        <p class="muted">Create employee login accounts and assign a counter.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/admin/dashboard.php">Dashboard</a>
</div>
<form class="card form-grid" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <h2 class="span-2">Create staff account</h2><label>Full name<input name="full_name" required></label><label>Email<input type="email" name="email" required></label><label>Mobile<input name="mobile"></label><label>Password (min. 8 characters)<input type="password" name="password" minlength="8" required></label><label>Department<select name="department_id" id="dept" required>
            <option value="">Select</option><?php foreach ($deps as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?>
        </select></label><label>Counter<select name="counter_id" id="counter" required>
            <option value="">Choose department first</option>
        </select></label>
    <div class="span-2"><button class="btn primary">Create staff</button></div>
</form>
<?php if ($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<div class="card">
    <h2>Staff accounts</h2><?php show_flash(); ?><div class="table-wrap">
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Counter</th>
                <th>Status</th>
                <th>Control</th>
            </tr><?php foreach ($rows as $r): ?><tr>
                    <td><?= e($r['full_name']) ?></td>
                    <td><?= e($r['email']) ?></td>
                    <td><?= e($r['department_name']) ?></td>
                    <td><?= e($r['counter_name']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td>
                        <form method="post" action="/HackInnovate-Eklavya/admin/staff/toggle.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="status" value="<?= $r['status'] === 'active' ? 'inactive' : 'active' ?>"><button class="btn tiny secondary"><?= $r['status'] === 'active' ? 'Deactivate' : 'Activate' ?></button></form>
                    </td>
                </tr><?php endforeach; ?>
        </table>
    </div>
</div>
<script>
    const counterData = <?= json_encode(array_map(fn($r) => ['id' => (int)$r['id'], 'department_id' => (int)$r['department_id'], 'name' => $r['counter_name']], (function () use ($pdo, $cid) {
                            $x = $pdo->prepare("SELECT id,department_id,counter_name FROM counters WHERE company_id=? AND status='active'");
                            $x->execute([$cid]);
                            return $x->fetchAll();
                        })())) ?>;
    document.getElementById('dept').addEventListener('change', e => {
        const s = document.getElementById('counter');
        s.innerHTML = '<option value="">Select counter</option>';
        counterData.filter(c => c.department_id == e.target.value).forEach(c => s.add(new Option(c.name, c.id)));
    });
</script>
<?php page_footer(); ?>