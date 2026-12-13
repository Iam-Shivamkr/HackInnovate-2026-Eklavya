<?php
require_once __DIR__ . '/config/database.php';
$result = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $token = strtoupper(trim($_POST['token_number'] ?? ''));
  $mobile = preg_replace('/\D+/', '', $_POST['mobile'] ?? '');
  $stmt = $pdo->prepare("SELECT t.id,t.token_number,t.status,t.created_at,u.name,d.name AS department FROM tokens t JOIN users u ON u.id=t.user_id JOIN departments d ON d.id=t.department_id WHERE t.token_number=? AND u.mobile=? LIMIT 1");
  $stmt->execute([$token,$mobile]); $result = $stmt->fetch();
  if (!$result) $error = 'No matching token found. Check your token number and mobile number.';
  else {
    $ahead = $pdo->prepare("SELECT COUNT(*) FROM tokens WHERE department_id=(SELECT department_id FROM tokens WHERE id=?) AND status='waiting' AND created_at < (SELECT created_at FROM tokens WHERE id=?)");
    $ahead->execute([$result['id'],$result['id']]); $result['ahead'] = (int)$ahead->fetchColumn();
    $running = $pdo->prepare("SELECT token_number FROM tokens WHERE department_id=(SELECT department_id FROM tokens WHERE id=?) AND status='serving' LIMIT 1");
    $running->execute([$result['id']]); $result['running'] = $running->fetchColumn() ?: 'No token currently serving';
  }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Queue status | QueueFlow</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="form-page"><header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a><a href="index.php" class="text-link">← Home</a></header><main class="status-wrap"><div class="section-heading"><span class="eyebrow">QUEUE TRACKER</span><h1>Know when <em>it's your turn.</em></h1><p>Enter the token number and mobile number used during registration.</p></div><form class="panel form-card status-form" method="post"><label>Token number<input name="token_number" required placeholder="Example: G-024" value="<?= htmlspecialchars($_POST['token_number'] ?? '') ?>"></label><label>Registered mobile number<input name="mobile" required inputmode="numeric" placeholder="Your mobile number"></label><button class="btn full">Check queue status</button><?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?></form>
<?php if ($result): ?><section class="panel result-card"><span class="eyebrow">YOUR QUEUE STATUS</span><div class="result-token"><?= htmlspecialchars($result['token_number']) ?></div><span class="status-pill"><?= htmlspecialchars(strtoupper($result['status'])) ?></span><div class="result-stats"><div><small>NOW SERVING</small><strong><?= htmlspecialchars($result['running']) ?></strong></div><div><small>PEOPLE AHEAD</small><strong><?= (int)$result['ahead'] ?></strong></div></div><p class="muted">Department: <?= htmlspecialchars($result['department']) ?></p></section><?php endif; ?></main></body></html>