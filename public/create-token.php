<?php
require_once __DIR__ . '/../includes/bootstrap.php';
verify_csrf();
$cid = (int)($_POST['company_id'] ?? 0);
$did = (int)($_POST['department_id'] ?? 0);
$name = trim($_POST['customer_name'] ?? '');
$mobile = trim($_POST['customer_mobile'] ?? '');
$email = trim($_POST['customer_email'] ?? '');
$message = trim($_POST['customer_message'] ?? '');
if (!$cid || !$did || !$name || strlen($name) > 120 || strlen($message) > 500 || !preg_match('/^[6-9][0-9]{9}$/', $mobile) || ($email && !filter_var($email, FILTER_VALIDATE_EMAIL))) exit('Please enter a valid 10-digit Indian mobile number and complete the required fields.');
$mobile = '+91' . $mobile;
try {
    $pdo->beginTransaction();
    $co = $pdo->prepare("SELECT c.company_name,c.company_code,c.status,s.average_service_minutes,s.token_prefix FROM companies c JOIN company_settings s ON s.company_id=c.id WHERE c.id=? AND c.status='active' AND c.deleted_at IS NULL AND s.allow_public_tokens=1");
    $co->execute([$cid]);
    $company = $co->fetch();
    $dep = $pdo->prepare("SELECT department_name FROM departments WHERE id=? AND company_id=? AND status='active'");
    $dep->execute([$did, $cid]);
    $department = $dep->fetch();
    if (!$company || !$department) throw new RuntimeException('Selected company or department is not available.');
    // Lock the department row so simultaneous registrations receive distinct sequence numbers.
    $lock = $pdo->prepare("SELECT id FROM departments WHERE id=? AND company_id=? FOR UPDATE");
    $lock->execute([$did, $cid]);
    $lock->fetch();
    $cs = $pdo->prepare("SELECT c.id,c.counter_name,(SELECT COUNT(*) FROM tokens t WHERE t.company_id=c.company_id AND t.counter_id=c.id AND t.status IN ('pending','called','serving')) workload FROM counters c WHERE c.company_id=? AND c.department_id=? AND c.status='active' ORDER BY workload ASC,c.last_assigned_at ASC,c.id ASC LIMIT 1 FOR UPDATE");
    $cs->execute([$cid, $did]);
    $counter = $cs->fetch();
    if (!$counter) throw new RuntimeException('No active counter is available in this department right now.');
    $seq = $pdo->prepare("SELECT COALESCE(MAX(queue_sequence),0)+1 FROM tokens WHERE company_id=? AND department_id=?");
    $seq->execute([$cid, $did]);
    $sequence = (int)$seq->fetchColumn();
    $prefix = preg_replace('/[^A-Z0-9]/', '', strtoupper($company['token_prefix']));
    $token = $prefix . '-' . $cid . '-' . date('ymd') . '-' . str_pad((string)$sequence, 4, '0', STR_PAD_LEFT);
    $wait = (int)$counter['workload'] * (int)$company['average_service_minutes'];
    $ins = $pdo->prepare("INSERT INTO tokens(company_id,department_id,counter_id,token_number,customer_name,customer_mobile,customer_email,customer_message,status,queue_priority,queue_sequence,estimated_wait_minutes) VALUES(?,?,?,?,?,?,?,?,'pending',100,?,?)");
    $ins->execute([$cid, $did, $counter['id'], $token, $name, $mobile, $email ?: null, $message ?: null, $sequence, $wait]);
    $tokenId = (int)$pdo->lastInsertId();
    $pdo->prepare("UPDATE counters SET last_assigned_at=NOW() WHERE id=?")->execute([$counter['id']]);
    log_event($pdo, $cid, $tokenId, 'customer', null, 'created', null, 'pending', 'Public token registration');
    log_event($pdo, $cid, $tokenId, 'system', null, 'counter_assigned', null, null, 'Automatically assigned to ' . $counter['counter_name']);
    $pdo->commit();
    $_SESSION['last_token'] = ['id' => $tokenId, 'company_id' => $cid, 'token_number' => $token];
    redirect('/HackInnovate-Eklavya/public/receipt.php?id=' . $tokenId . '&mobile=' . urlencode($mobile));
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(400);
    page_header('Token registration', true);
    echo '<div class="alert error">' . e($e->getMessage()) . '</div><a class="btn secondary" href="/HackInnovate-Eklavya/public/register.php">Try again</a>';
    page_footer(true);
}
