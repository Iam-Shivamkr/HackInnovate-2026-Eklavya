<?php
session_start();
require_once __DIR__ . '/config/database.php';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $identity = trim($_POST['identity'] ?? '');
  $password = $_POST['password'] ?? '';
  $admin = $pdo->prepare("SELECT id,name,email,mobile,password_hash,'admin' AS role FROM admins WHERE email=? OR mobile=? LIMIT 1");
  $admin->execute([$identity, $identity]);
  $account = $admin->fetch();
  if (!$account) {
    $staff = $pdo->prepare("SELECT id,name,email,mobile,password_hash,'staff' AS role FROM staff WHERE (email=? OR mobile=?) AND is_active=1 LIMIT 1");
    $staff->execute([$identity, $identity]);
    $account = $staff->fetch();
  }
  if ($account && password_verify($password, $account['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $account['id'];
    $_SESSION['role'] = $account['role'];
    $_SESSION['name'] = $account['name'];
    header('Location: ' . ($account['role'] === 'admin' ? 'admin/dashboard.php' : 'staff/dashboard.php'));
    exit;
  }
  $error = 'Invalid login details.';
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin & Staff Login | QueueFlow</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="form-page">
  <header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a><a href="index.php" class="text-link">← Home</a></header>
  <main class="login-wrap">
    <form class="panel form-card" method="post"><span class="eyebrow">TEAM ACCESS</span>
      <h1>Welcome <em>back.</em></h1>
      <p class="muted">Admin and staff sign in here. Public users do not need an account.</p><?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?><label>Mobile number or email<input name="identity" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn full">Sign in</button>
    </form>
  </main>
</body>

</html>