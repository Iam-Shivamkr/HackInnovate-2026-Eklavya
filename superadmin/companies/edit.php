<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('super_admin');
$id = (int)($_GET['id'] ?? 0);
$q = $pdo->prepare("SELECT c.*,a.id admin_id,a.full_name admin_name,a.email admin_email,a.mobile admin_mobile FROM companies c LEFT JOIN admins a ON a.company_id=c.id WHERE c.id=? AND c.deleted_at IS NULL LIMIT 1");
$q->execute([$id]);
$c = $q->fetch();
if (!$c) {
    http_response_code(404);
    exit('Company not found.');
}
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['company_name'] ?? '');
    $code = strtoupper(trim($_POST['company_code'] ?? ''));
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $adminName = trim($_POST['admin_name'] ?? '');
    $adminEmail = trim($_POST['admin_email'] ?? '');
    $adminMobile = trim($_POST['admin_mobile'] ?? '');
    if (!$name || !preg_match('/^[A-Z0-9-]{3,30}$/', $code) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$adminName || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) $error = 'Please check all required fields.';
    else {
        try {
            $pdo->beginTransaction();
            $q = $pdo->prepare("UPDATE companies SET company_name=?,company_code=?,email=?,phone=?,address=? WHERE id=? AND deleted_at IS NULL");
            $q->execute([$name, $code, $email, $phone, $address, $id]);
            $q = $pdo->prepare("UPDATE admins SET full_name=?,email=?,mobile=? WHERE company_id=?");
            $q->execute([$adminName, $adminEmail, $adminMobile, $id]);
            $pdo->commit();
            $success = 'Company profile updated.';
            $q = $pdo->prepare("SELECT c.*,a.id admin_id,a.full_name admin_name,a.email admin_email,a.mobile admin_mobile FROM companies c LEFT JOIN admins a ON a.company_id=c.id WHERE c.id=?");
            $q->execute([$id]);
            $c = $q->fetch();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Could not save changes. Company code or email may already exist.';
        }
    }
}
page_header('Edit Company');
?>
<div class="page-heading">
    <div>
        <h1>Edit company</h1>
        <p class="muted">Update company and primary admin details.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/superadmin/companies/index.php">Back to companies</a>
</div>
<form class="card form-grid" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><?php if ($error): ?><div class="alert error span-2"><?= e($error) ?></div><?php endif; ?><?php if ($success): ?><div class="alert success span-2"><?= e($success) ?></div><?php endif; ?>
    <h2 class="span-2">Company details</h2><label>Company name<input name="company_name" required value="<?= e($c['company_name']) ?>"></label><label>Company code<input name="company_code" required value="<?= e($c['company_code']) ?>"></label><label>Company email<input type="email" name="email" required value="<?= e($c['email']) ?>"></label><label>Phone<input name="phone" value="<?= e($c['phone']) ?>"></label><label class="span-2">Address<textarea name="address"><?= e($c['address']) ?></textarea></label>
    <h2 class="span-2">Primary Admin</h2><label>Admin name<input name="admin_name" required value="<?= e($c['admin_name']) ?>"></label><label>Admin email<input type="email" name="admin_email" required value="<?= e($c['admin_email']) ?>"></label><label>Admin mobile<input name="admin_mobile" value="<?= e($c['admin_mobile']) ?>"></label>
    <div class="span-2"><button class="btn primary">Save changes</button></div>
</form>
<?php page_footer(); ?>