<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = require_role('super_admin');
$msg = '';
$error = '';

$q = $pdo->prepare("SELECT id, full_name, username, email, mobile, password_hash, avatar_path, status, created_at FROM super_admins WHERE id=?");
$q->execute([$u['id']]);
$profile = $q->fetch();

if (!$profile) {
    $_SESSION = [];
    session_destroy();
    redirect('/HackInnovate-Eklavya/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $newPass = $_POST['new_password'] ?? '';
    $avatarPath = $profile['avatar_path'];

    if ($name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid name, username and email.';
    } else {
        try {
            if (!empty($_FILES['avatar']['name'])) {
                $file = $_FILES['avatar'];
                if (!is_uploaded_file($file['tmp_name'])) {
                    throw new RuntimeException('Invalid profile photo upload.');
                }
                if ($file['size'] > 2 * 1024 * 1024) {
                    throw new RuntimeException('Profile photo must be smaller than 2 MB.');
                }
                $imageInfo = @getimagesize($file['tmp_name']);
                if (!$imageInfo || !in_array($imageInfo['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
                    throw new RuntimeException('Profile photo must be JPG, PNG or WebP.');
                }
                $extension = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$imageInfo['mime']];
                $uploadDir = __DIR__ . '/../assets/uploads/profiles';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                    throw new RuntimeException('Could not create profile photo directory.');
                }
                $filename = 'superadmin-' . $u['id'] . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
                if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
                    throw new RuntimeException('Could not save profile photo.');
                }
                $avatarPath = '/HackInnovate-Eklavya/assets/uploads/profiles/' . $filename;
            }

            $mobileDigits = preg_replace('/\D/', '', $mobile);
            if (str_starts_with($mobileDigits, '91') && strlen($mobileDigits) === 12) {
                $mobileDigits = substr($mobileDigits, 2);
            }
            if ($mobileDigits !== '' && !preg_match('/^[6-9][0-9]{9}$/', $mobileDigits)) {
                throw new RuntimeException('Phone number must contain exactly 10 digits beginning with 6, 7, 8 or 9.');
            }
            $mobileToSave = $mobileDigits === '' ? null : '+91' . $mobileDigits;

            if ($newPass !== '') {
                if (strlen($newPass) < 8) {
                    throw new RuntimeException('New password must be at least 8 characters.');
                }
                $q = $pdo->prepare("UPDATE super_admins SET full_name=?, username=?, email=?, mobile=?, password_hash=?, avatar_path=? WHERE id=?");
                $q->execute([$name, $username, $email, $mobileToSave, password_hash($newPass, PASSWORD_DEFAULT), $avatarPath, $u['id']]);
            } else {
                $q = $pdo->prepare("UPDATE super_admins SET full_name=?, username=?, email=?, mobile=?, avatar_path=? WHERE id=?");
                $q->execute([$name, $username, $email, $mobileToSave, $avatarPath, $u['id']]);
            }

            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $msg = 'Profile updated.';
            $q = $pdo->prepare("SELECT id, full_name, username, email, mobile, password_hash, avatar_path, status, created_at FROM super_admins WHERE id=?");
            $q->execute([$u['id']]);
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
        <p class="muted">Manage your Super Admin account details.</p>
    </div>
</div>

<form class="card form-grid" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <?php if ($error): ?><div class="alert error span-2"><?= e($error) ?></div><?php endif; ?>
    <?php if ($msg): ?><div class="alert success span-2"><?= e($msg) ?></div><?php endif; ?>

    <div class="span-2 profile-card-header">
        <?php if (!empty($profile['avatar_path'])): ?>
            <img class="profile-avatar" src="<?= e($profile['avatar_path']) ?>" alt="Super Admin profile photo">
        <?php else: ?>
            <div class="profile-avatar"><?= e(strtoupper(substr($profile['full_name'], 0, 1))) ?></div>
        <?php endif; ?>
        <div>
            <strong><?= e($profile['full_name']) ?></strong>
            <small class="muted">Account created <?= e(date('d M Y, h:i A', strtotime($profile['created_at']))) ?></small>
        </div>
    </div>
    <label class="span-2">Profile photo
        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG or WebP. Maximum 2 MB.</small>
    </label>
    <label>Full name
        <input name="full_name" required autocomplete="name" value="<?= e($profile['full_name']) ?>">
    </label>
    <label>Username
        <input name="username" required maxlength="100" autocomplete="username" value="<?= e($profile['username'] ?? '') ?>">
    </label>
    <label>Email
        <input type="email" name="email" required autocomplete="email" value="<?= e($profile['email']) ?>">
    </label>
    <label>Phone number
        <div class="phone-field"><span>+91</span><input name="mobile" inputmode="numeric" maxlength="10" pattern="[6-9][0-9]{9}" value="<?= e(preg_replace('/^\+91/', '', $profile['mobile'] ?? '')) ?>" placeholder="10-digit mobile number"></div>
    </label>
    <label>Account status
        <input value="<?= e(ucfirst($profile['status'])) ?>" disabled>
    </label>
    <label>New password (optional)
        <input type="password" name="new_password" minlength="8" autocomplete="new-password" placeholder="Leave blank to keep current">
    </label>
    <div class="span-2">
        <button class="btn primary">Save profile</button>
    </div>
</form>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const phone = document.querySelector('input[name="mobile"]');
        if (!phone) return;
        phone.addEventListener("input", function() {
            phone.value = phone.value.replace(/[^0-9]/g, "").slice(0, 10);
        });
        phone.addEventListener("blur", function() {
            phone.setCustomValidity(!phone.value || /^[6-9][0-9]{9}$/.test(phone.value) ? "" : "Enter exactly 10 digits beginning with 6, 7, 8 or 9.");
        });
    });
</script>
<?php page_footer(); ?>