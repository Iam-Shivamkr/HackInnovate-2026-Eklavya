<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$u = require_role('super_admin');
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $company = trim($_POST['company_name'] ?? '');
    $code = strtoupper(trim($_POST['company_code'] ?? ''));
    $email = trim($_POST['company_email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $name = trim($_POST['admin_name'] ?? '');
    $adminEmail = trim($_POST['admin_email'] ?? '');
    $mobile = trim($_POST['admin_mobile'] ?? '');
    $password = $_POST['admin_password'] ?? '';
    if (!$company || !preg_match('/^[A-Z0-9-]{3,30}$/', $code) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$name || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) $error = 'Complete all required fields. Admin password must be at least 8 characters.';
    else {
        try {
            $pdo->beginTransaction();
            $s = $pdo->prepare("INSERT INTO companies(company_code,company_name,email,phone,address,status,created_by) VALUES(?,?,?,?,?,'active',?)");
            $s->execute([$code, $company, $email, $phone, $address, $u['id']]);
            $cid = (int)$pdo->lastInsertId();
            $s = $pdo->prepare("INSERT INTO admins(company_id,full_name,email,mobile,password_hash,status) VALUES(?,?,?,?,?,'active')");
            $s->execute([$cid, $name, $adminEmail, $mobile, password_hash($password, PASSWORD_DEFAULT)]);
            $s = $pdo->prepare("INSERT INTO company_settings(company_id) VALUES(?)");
            $s->execute([$cid]);
            $pdo->commit();
            notify_superadmin_company_registered($pdo, ['company_name' => $company, 'company_code' => $code, 'admin_email' => $adminEmail]);
            $success = 'Company and its Admin account have been created. Notification logged; WhatsApp delivery requires configured Cloud API credentials.';
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Could not create company. Check duplicate company code or email.';
        }
    }
}
page_header('Create Company');
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">SUPER ADMIN</div>
        <h1>Create a company</h1>
        <p class="muted">Only Super Admin can onboard a company.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/superadmin/dashboard.php">← Dashboard</a>
</div>
<form class="card form-grid" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <?php if ($error): ?><div class="alert error span-2"><?= e($error) ?></div><?php endif; ?><?php if ($success): ?><div class="alert success span-2"><?= e($success) ?></div><?php endif; ?>
    <h2 class="span-2">Company details</h2><label>Company name<input name="company_name" required></label><label>Company code<input name="company_code" required placeholder="ACME01"></label><label>Company email<input type="email" name="company_email" required></label><label>Phone<input name="phone"></label><label class="span-2">Address<textarea name="address" rows="2"></textarea></label>
    <h2 class="span-2">Company Admin account</h2><label>Admin full name<input name="admin_name" required></label><label>Admin email<input type="email" name="admin_email" required></label><label>Mobile<input name="admin_mobile"></label><label>Temporary password<input type="password" name="admin_password" minlength="8" required></label>
    <div class="span-2"><button class="btn primary">Create company & admin</button></div>
</form>
<?php page_footer(); ?>