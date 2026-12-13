<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = require_role('admin');
$cid = (int)$u['company_id'];
$msg = '';
$q = $pdo->prepare("SELECT c.*,s.average_service_minutes,s.token_prefix,s.allow_public_tokens FROM companies c JOIN company_settings s ON s.company_id=c.id WHERE c.id=?");
$q->execute([$cid]);
$data = $q->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $avg = max(1, min(120, (int)($_POST['average_service_minutes'] ?? 5)));
    $prefix = strtoupper(preg_replace('/[^A-Z0-9]/', '', $_POST['token_prefix'] ?? 'QF'));
    $allow = isset($_POST['allow_public_tokens']) ? 1 : 0;
    $pdo->beginTransaction();
    try {
        $pdo->prepare("UPDATE companies SET phone=?,address=? WHERE id=?")->execute([$phone, $address, $cid]);
        $pdo->prepare("UPDATE company_settings SET average_service_minutes=?,token_prefix=?,allow_public_tokens=? WHERE company_id=?")->execute([$avg, $prefix ?: 'QF', $allow, $cid]);
        $pdo->commit();
        $msg = 'Company settings saved.';
        $q->execute([$cid]);
        $data = $q->fetch();
    } catch (Throwable $e) {
        $pdo->rollBack();
        $msg = 'Could not save settings.';
    }
}
page_header('Company Settings');
?>
<div class="page-heading">
    <div>
        <h1>Company settings</h1>
        <p class="muted">Configure token receipt and waiting-time estimates.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/admin/dashboard.php">Dashboard</a>
</div>
<form class="card form-grid" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><?php if ($msg): ?><div class="alert success span-2"><?= e($msg) ?></div><?php endif; ?>
    <label>Company name<input value="<?= e($data['company_name']) ?>" disabled></label><label>Company email<input value="<?= e($data['email']) ?>" disabled></label><label>Phone<input name="phone" value="<?= e($data['phone']) ?>"></label><label>Token prefix<input name="token_prefix" maxlength="10" value="<?= e($data['token_prefix']) ?>"></label><label>Average service time (minutes)<input type="number" min="1" max="120" name="average_service_minutes" value="<?= $data['average_service_minutes'] ?>"></label><label class="checkbox-label"><input type="checkbox" name="allow_public_tokens" value="1" <?= $data['allow_public_tokens'] ? 'checked' : '' ?>> Allow public token registration</label><label class="span-2">Address<textarea name="address" rows="3"><?= e($data['address']) ?></textarea></label>
    <div class="span-2"><button class="btn primary">Save settings</button></div>
</form>
<?php page_footer(); ?>