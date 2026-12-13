<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/config/database.php';

if (empty($_SESSION['company_register_csrf'])) {
    $_SESSION['company_register_csrf'] = bin2hex(random_bytes(32));
}

$errors = [];
$old = [
    'company_name' => '',
    'owner_name' => '',
    'mobile' => '',
    'email' => '',
    'business_type' => '',
    'address' => ''
];

$businessTypes = [
    'Hospital / Clinic',
    'Bank / Financial Services',
    'Educational Institution',
    'Government / Public Service',
    'Service Centre',
    'Retail / Shopping',
    'Other'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = trim((string)($_POST[$field] ?? ''));
    }

    $mobile = preg_replace('/\D+/', '', $old['mobile']);
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');
    $csrf = (string)($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['company_register_csrf'], $csrf)) {
        $errors[] = 'Your session expired. Refresh the page and try again.';
    }
    if ($old['company_name'] === '' || mb_strlen($old['company_name']) < 2) {
        $errors[] = 'Enter a valid company or organization name.';
    }
    if ($old['owner_name'] === '' || mb_strlen($old['owner_name']) < 2) {
        $errors[] = 'Enter the owner or primary administrator name.';
    }
    if (strlen($mobile) < 10 || strlen($mobile) > 15) {
        $errors[] = 'Enter a valid mobile number with 10 to 15 digits.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid business email address.';
    }
    if (!in_array($old['business_type'], $businessTypes, true)) {
        $errors[] = 'Choose a valid business category.';
    }
    if ($old['address'] === '') {
        $errors[] = 'Enter your company address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Password and confirm password do not match.';
    }

    if (!$errors) {
        try {
            $duplicate = $pdo->prepare(
                'SELECT id FROM companies WHERE email = ? OR mobile = ? LIMIT 1'
            );
            $duplicate->execute([$old['email'], $mobile]);

            if ($duplicate->fetch()) {
                $errors[] = 'An account with this email or mobile number already exists. Please use company login.';
            } else {
                $pdo->beginTransaction();

                // The random suffix makes the public Company ID hard to guess.
                $companyCode = 'QF-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $insert = $pdo->prepare(
                    'INSERT INTO companies
                    (company_code, company_name, owner_name, mobile, email, business_type, address, password_hash, status, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, "active", NOW())'
                );
                $insert->execute([
                    $companyCode,
                    $old['company_name'],
                    $old['owner_name'],
                    $mobile,
                    $old['email'],
                    $old['business_type'],
                    $old['address'],
                    $passwordHash
                ]);

                $companyId = (int)$pdo->lastInsertId();
                $pdo->commit();

                $_SESSION['company_registration_success'] = [
                    'company_code' => $companyCode,
                    'company_name' => $old['company_name'],
                    'email' => $old['email']
                ];
                header('Location: company-registration-success.php');
                exit;
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = (defined('APP_DEBUG') && APP_DEBUG)
                ? 'Registration error: ' . $e->getMessage()
                : 'We could not complete registration right now. Please try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Register your organization on QueueFlow and manage digital queues, departments, counters and staff from one dashboard.">
    <meta name="theme-color" content="#F4EFE5">
    <title>Register Your Company | QueueFlow</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .company-register-page{min-height:100vh;background:var(--cream)}
        .company-register-main{width:min(1120px,calc(100% - 40px));margin:54px auto 80px;display:grid;grid-template-columns:.88fr 1.12fr;gap:58px;align-items:start}
        .company-side{position:sticky;top:35px;padding:24px 0}
        .company-side h1{font:800 clamp(38px,4.5vw,56px)/1.08 Manrope,sans-serif;letter-spacing:-2.8px;margin:18px 0}
        .company-side h1 em{font-style:normal;color:var(--terra)}
        .company-side>p{max-width:420px;color:var(--muted);font-size:14px;line-height:1.85}
        .company-benefits{display:grid;gap:15px;margin-top:35px}
        .company-benefit{display:flex;gap:12px;align-items:flex-start;font-size:12px;color:var(--ink)}
        .company-benefit .check{width:25px;height:25px;flex:0 0 25px;border-radius:8px;background:#68745b1b;color:var(--sage);display:grid;place-items:center;font-weight:800}
        .company-form-card{padding:32px}
        .company-form-head{margin-bottom:22px}
        .company-form-head h2{font:800 24px Manrope;margin:0 0 7px;letter-spacing:-.8px}
        .company-form-head p{margin:0}
        .company-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}
        .company-form-grid .span-two{grid-column:1/-1}
        .company-form-card label{display:block;margin-top:16px;font-size:11px;font-weight:700}
        .company-form-card label small{color:var(--muted);font-weight:400}
        .company-form-card input,.company-form-card select,.company-form-card textarea{width:100%;margin-top:8px;padding:13px 12px;border:1px solid var(--line);border-radius:8px;background:#fffefa;color:var(--ink);font:13px 'DM Sans',sans-serif;outline:none}
        .company-form-card textarea{min-height:88px;resize:vertical}
        .company-form-card input:focus,.company-form-card select:focus,.company-form-card textarea:focus{border-color:var(--terra);box-shadow:0 0 0 3px #d9774518}
        .company-form-card .btn{width:100%;margin-top:24px}
        .company-form-foot{text-align:center;margin:15px 0 0;font-size:11px;color:var(--muted)}
        .company-form-foot a,.company-login-link{color:var(--terra);font-weight:700}
        .company-alert{padding:13px 15px;border-radius:9px;background:#fae7df;color:#923f26;font-size:12px;line-height:1.7;margin:15px 0}
        .company-alert ul{margin:0;padding-left:18px}
        .required-mark{color:var(--terra)}
        .company-secure-note{display:flex;gap:8px;align-items:center;margin-top:17px;color:var(--muted);font-size:10px}
        @media(max-width:800px){.company-register-main{grid-template-columns:1fr;gap:18px;margin-top:30px}.company-side{position:static;padding:0}.company-side h1{font-size:43px}.company-benefits{grid-template-columns:1fr 1fr;gap:12px;margin:22px 0}.company-form-card{padding:24px}}
        @media(max-width:520px){.company-register-main{width:calc(100% - 28px)}.company-form-grid{grid-template-columns:1fr}.company-form-grid .span-two{grid-column:auto}.company-benefits{grid-template-columns:1fr}.company-form-card{padding:20px}.site-header nav{display:none}}
    </style>
</head>
<body class="company-register-page">
<header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a>
    <nav>
        <a href="index.php">Home</a>
        <a href="status.php">Queue status</a>
        <a class="btn btn-small" href="company-login.php">Company login</a>
    </nav>
</header>

<main class="company-register-main">
    <section class="company-side">
        <span class="eyebrow"><i></i> JOIN THE QUEUEFLOW NETWORK</span>
        <h1>Bring your service online. <em>Not your waiting line.</em></h1>
        <p>Create your organization account and manage customer queues, departments, service counters and staff from one simple workspace.</p>

        <div class="company-benefits">
            <div class="company-benefit"><span class="check">✓</span><span><strong>Your own workspace</strong><br><small class="muted">Separate company dashboard and data.</small></span></div>
            <div class="company-benefit"><span class="check">✓</span><span><strong>Manage your team</strong><br><small class="muted">Add staff and assign service counters.</small></span></div>
            <div class="company-benefit"><span class="check">✓</span><span><strong>Digital queue tokens</strong><br><small class="muted">Issue and monitor tokens by department.</small></span></div>
            <div class="company-benefit"><span class="check">✓</span><span><strong>Live queue visibility</strong><br><small class="muted">Help visitors check their turn online.</small></span></div>
        </div>
    </section>

    <form class="panel company-form-card" method="post" action="company-register.php" autocomplete="on">
        <div class="company-form-head">
            <span class="eyebrow">COMPANY REGISTRATION</span>
            <h2>Create your organization account</h2>
            <p class="muted">Enter your business details and create your company admin password.</p>
        </div>

        <?php if ($errors): ?>
            <div class="company-alert" role="alert">
                <ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['company_register_csrf'], ENT_QUOTES, 'UTF-8') ?>">

        <div class="company-form-grid">
            <label class="span-two">Company / Organization name <span class="required-mark">*</span>
                <input type="text" name="company_name" required maxlength="160" placeholder="e.g. ABC Healthcare Pvt. Ltd." value="<?= htmlspecialchars($old['company_name'], ENT_QUOTES, 'UTF-8') ?>">
            </label>

            <label>Owner / Admin full name <span class="required-mark">*</span>
                <input type="text" name="owner_name" required maxlength="120" placeholder="Your full name" value="<?= htmlspecialchars($old['owner_name'], ENT_QUOTES, 'UTF-8') ?>">
            </label>

            <label>Business mobile number <span class="required-mark">*</span>
                <input type="tel" name="mobile" required inputmode="tel" maxlength="18" placeholder="10-digit mobile number" value="<?= htmlspecialchars($old['mobile'], ENT_QUOTES, 'UTF-8') ?>">
            </label>

            <label class="span-two">Business email address <span class="required-mark">*</span>
                <input type="email" name="email" required maxlength="190" placeholder="name@company.com" value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>">
            </label>

            <label class="span-two">Business category <span class="required-mark">*</span>
                <select name="business_type" required>
                    <option value="">Select your business type</option>
                    <?php foreach ($businessTypes as $type): ?>
                        <option value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>" <?= $old['business_type'] === $type ? 'selected' : '' ?>><?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="span-two">Company address <span class="required-mark">*</span>
                <textarea name="address" required maxlength="500" placeholder="Enter complete business address"><?= htmlspecialchars($old['address'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </label>

            <label>Create password <span class="required-mark">*</span>
                <input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimum 8 characters">
            </label>

            <label>Confirm password <span class="required-mark">*</span>
                <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password" placeholder="Enter password again">
            </label>
        </div>

        <button class="btn" type="submit">Create company account <span>↗</span></button>
        <div class="company-secure-note"><span>🔒</span><span>Your password is securely hashed. Each company gets a separate account ID.</span></div>
        <p class="company-form-foot">Already registered? <a href="company-login.php">Login to your company</a></p>
    </form>
</main>
<footer class="site-footer wrap">
    <a class="brand" href="index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a>
    <span>Smart Digital Queue & Appointment Management</span>
    <span>© <?= date('Y') ?> QueueFlow</span>
</footer>
</body>
</html>