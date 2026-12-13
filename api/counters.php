<?php
require_once __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
$cid = (int)($_GET['company_id'] ?? 0);
$did = (int)($_GET['department_id'] ?? 0);
$s = $pdo->prepare("SELECT x.id,x.counter_name FROM counters x JOIN companies c ON c.id=x.company_id WHERE x.company_id=? AND x.department_id=? AND x.status='active' AND c.status='active' AND c.deleted_at IS NULL ORDER BY x.counter_name");
$s->execute([$cid, $did]);
echo json_encode($s->fetchAll());
