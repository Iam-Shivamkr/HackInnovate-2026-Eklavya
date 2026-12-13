<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = require_role('admin');
$cid = (int)$u['company_id'];
$msg = '';
$error = '';
$q = $pdo->prepare("SELECT * FROM admins WHERE id=? AND company_id=?");
$q->execute([$u['id'], $cid]);
$profile = $q->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $newPass = $_POST['new_password'] ?? '';
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid name and email.';
    else {
        try {
            if ($newPass !== '') {
                if (strlen($newPass) < 8) throw new RuntimeException('New password must be at least 8 characters.');
                $q = $pdo->prepare("UPDATE admins SET full_name=?,email=?,mobile=?,password_hash=? WHERE id=? AND company_id=?");
                $q->execute([$name, $email, $mobile, password_hash($newPass, PASSWORD_DEFAULT), $u['id'], $cid]);
            } else {
                $q = $pdo->prepare("UPDATE admins SET full_name=?,email=?,mobile=? WHERE id=? AND company_id=?");
                $q->execute([$name, $email, $mobile, $u['id'], $cid]);
            }
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $msg = 'Profile updated.';
            $q = $pdo->prepare("SELECT * FROM admins WHERE id=? AND company_id=?");
            $q->execute([$u['id'], $cid]);
            $profile = $q->fetch();
        } catch (Throwable $e) {
            $error = $e instanceof RuntimeException ? $e->getMessage() : 'Email may already be in use.';
        }
    }
}
page_header('My Profile');
?>
<div class="page-heading">
    <div>
        <h1>My profile</h1>
        <p class="muted">Manage your Company Admin account details.</p>
    </div>
</div>
<form class="card form-grid" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><?php if ($error): ?><div class="alert error span-2"><?= e($error) ?></div><?php endif; ?><?php if ($msg): ?><div class="alert success span-2"><?= e($msg) ?></div><?php endif; ?>
    <label>Full name<input name="full_name" required value="<?= e($profile['full_name']) ?>"></label><label>Email<input type="email" name="email" required value="<?= e($profile['email']) ?>"></label><label>Mobile<input name="mobile" value="<?= e($profile['mobile']) ?>"></label><label>New password (optional)<input type="password" name="new_password" minlength="8" placeholder="Leave blank to keep current"></label>
    <div class="span-2"><button class="btn primary">Save profile</button></div>
</form>
<?php page_footer(); ?>