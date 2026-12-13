<?php
require_once __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
$number = trim($_GET['token'] ?? '');
$mobile = trim($_GET['mobile'] ?? '');
$q = $pdo->prepare("SELECT t.id,t.token_number,t.status,t.created_at,t.company_id,t.department_id,t.queue_priority,t.queue_sequence,t.counter_id,c.company_name,d.department_name,co.counter_name,cs.average_service_minutes FROM tokens t JOIN companies c ON c.id=t.company_id JOIN departments d ON d.id=t.department_id LEFT JOIN counters co ON co.id=t.counter_id JOIN company_settings cs ON cs.company_id=t.company_id WHERE t.token_number=? AND t.customer_mobile=? AND c.deleted_at IS NULL LIMIT 1");
$q->execute([$number, $mobile]);
$t = $q->fetch();
if (!$t) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Token not found']);
    exit;
}
$pos = 0;
$wait = 0;
if (in_array($t['status'], ['pending', 'called'], true)) {
    $p = $pdo->prepare("SELECT COUNT(*)+1 FROM tokens x WHERE x.company_id=? AND x.department_id=? AND x.counter_id=? AND x.status IN ('pending','called') AND (x.queue_priority<? OR (x.queue_priority=? AND x.queue_sequence<?))");
    $p->execute([$t['company_id'], $t['department_id'], $t['counter_id'], $t['queue_priority'], $t['queue_priority'], $t['queue_sequence']]);
    $pos = (int)$p->fetchColumn();
    $wait = max(0, ($pos - 1) * (int)$t['average_service_minutes']);
}
echo json_encode(['ok' => true, 'token' => $t['token_number'], 'status' => $t['status'], 'company' => $t['company_name'], 'department' => $t['department_name'], 'counter' => $t['counter_name'], 'position' => $pos, 'wait_minutes' => $wait, 'updated_at' => date('c')]);
