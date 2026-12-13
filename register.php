<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$categories = [];
$departments = [];
try {
  $categories = $pdo->query("SELECT id, name FROM categories WHERE is_active=1 ORDER BY name")->fetchAll();
  $departments = $pdo->query("SELECT id, category_id, name FROM departments WHERE is_active=1 ORDER BY name")->fetchAll();
} catch (Throwable $e) { /* Database may not be configured yet. */ }
$success = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $mobile = preg_replace('/\D+/', '', $_POST['mobile'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $departmentId = (int)($_POST['department_id'] ?? 0);
  if ($name === '' || strlen($mobile) < 10 || $departmentId < 1) {
    $error = 'Please enter your name, a valid mobile number and choose a department.';
  } else {
    try {
      $pdo->beginTransaction();
      $check = $pdo->prepare("SELECT id, category_id, name FROM departments WHERE id=? AND is_active=1");
      $check->execute([$departmentId]); $dept = $check->fetch();
      if (!$dept) throw new RuntimeException('Please select a valid department.');
      $counter = $pdo->prepare("INSERT INTO department_counters (department_id, last_number) VALUES (?, 0) ON DUPLICATE KEY UPDATE department_id=VALUES(department_id)");
      $counter->execute([$departmentId]);
      $lock = $pdo->prepare("SELECT last_number FROM department_counters WHERE department_id=? FOR UPDATE");
      $lock->execute([$departmentId]); $next = ((int)$lock->fetchColumn()) + 1;
      $upd = $pdo->prepare("UPDATE department_counters SET last_number=? WHERE department_id=?");
      $upd->execute([$next, $departmentId]);
      $token = strtoupper(substr(preg_replace('/[^A-Z]/i', '', $dept['name']), 0, 1) ?: 'Q') . '-' . str_pad((string)$next, 3, '0', STR_PAD_LEFT);
      $insert = $pdo->prepare("INSERT INTO users (name, mobile, email) VALUES (?, ?, ?)");
      $insert->execute([$name, $mobile, $email !== '' ? $email : null]); $userId = (int)$pdo->lastInsertId();
      $tok = $pdo->prepare("INSERT INTO tokens (user_id, department_id, token_number, status, created_at) VALUES (?, ?, ?, 'waiting', NOW())");
      $tok->execute([$userId, $departmentId, $token]); $tokenId = (int)$pdo->lastInsertId();
      $pdo->commit();
      header('Location: ticket.php?id=' . $tokenId); exit;
    } catch (Throwable $e) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      $error = 'Registration could not be completed. Please try again. ' . (defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : '');
    }
  }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register | QueueFlow</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="form-page"><header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a><a href="index.php" class="text-link">← Back to home</a></header>
<main class="form-wrap"><div class="form-intro"><span class="eyebrow">YOUR TURN STARTS HERE</span><h1>Get your <em>digital token.</em></h1><p>No account needed. Just share your details and choose the service you need.</p><div class="form-note">✓ No user login required<br>✓ Digital ticket after registration<br>✓ Track status anytime</div></div>
<form class="panel form-card" method="post" novalidate><h2>Registration details</h2><p class="muted">Fields marked * are required.</p>
<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<label>Full name *<input name="name" required maxlength="120" placeholder="Enter your full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"></label>
<label>Mobile number *<input name="mobile" required inputmode="numeric" maxlength="15" placeholder="10-digit mobile number" value="<?= htmlspecialchars($_POST['mobile'] ?? '') ?>"></label>
<label>Email address <small>(optional)</small><input type="email" name="email" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
<label>Category *<select id="category" required><option value="">Choose a category</option><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?></select></label>
<label>Department *<select name="department_id" id="department" required><option value="">Choose a department</option><?php foreach ($departments as $d): ?><option value="<?= (int)$d['id'] ?>" data-category="<?= (int)$d['category_id'] ?>"><?= htmlspecialchars($d['name']) ?></option><?php endforeach; ?></select></label>
<button class="btn full" type="submit">Generate my token <span>↗</span></button><p class="tiny muted">By registering, you agree to be contacted about your queue status.</p></form></main>
<script src="assets/js/main.js"></script></body></html>