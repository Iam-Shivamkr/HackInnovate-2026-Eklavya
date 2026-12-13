<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) {
    $r = current_user()['role'];
    redirect($r === 'super_admin' ? '/HackInnovate-Eklavya/superadmin/dashboard.php' : ($r === 'admin' ? '/HackInnovate-Eklavya/admin/dashboard.php' : '/HackInnovate-Eklavya/staff/dashboard.php'));
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $tables = ['super_admin' => ['super_admins', null], 'admin' => ['admins', 'company_id'], 'staff' => ['staff', 'company_id']];
    if (isset($tables[$role])) {
        [$table, $companyField] = $tables[$role];
        $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE email=? AND status='active' LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            if ($role !== 'super_admin') {
                $c = $pdo->prepare("SELECT status,company_name,deleted_at FROM companies WHERE id=?");
                $c->execute([$row['company_id']]);
                $company = $c->fetch();
                if (!$company || $company['status'] !== 'active' || $company['deleted_at'] !== null) $row = false;
                else $row['company_name'] = $company['company_name'];
            }
            if ($row) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => (int)$row['id'], 'role' => $role, 'name' => $row['full_name'], 'email' => $row['email'], 'company_id' => $row['company_id'] ?? null, 'company_name' => $row['company_name'] ?? 'QueueFlow'];
                redirect($role === 'super_admin' ? '/HackInnovate-Eklavya/superadmin/dashboard.php' : ($role === 'admin' ? '/HackInnovate-Eklavya/admin/dashboard.php' : '/HackInnovate-Eklavya/staff/dashboard.php'));
            }
        }
    }
    $error = 'Login failed. Check your role, email and password.';
}
page_header('Login');
?>
<div class="auth-wrap">
    <form class="card auth-card" method="post">
        <h1>Welcome back</h1>
        <p class="muted">Sign in to your QueueFlow workspace.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Login as</label><select name="role" required>
            <option value="super_admin">Super Admin</option>
            <option value="admin">Company Admin</option>
            <option value="staff">Staff</option>
        </select>
        <label>Email</label><input type="email" name="email" required autocomplete="username" placeholder="name@company.com">
        <label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Your password">
        <button class="btn primary full">Sign in</button>
        <!-- <p class="tiny muted">Demo password for all seeded accounts: <strong>QueueFlow@123</strong></p> -->
    </form>
</div>
<?php page_footer(); ?>