<?php
require_once __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
$cid = (int)($_GET['company_id'] ?? 0);
$s = $pdo->prepare("SELECT d.id,d.department_name FROM departments d JOIN companies c ON c.id=d.company_id WHERE d.company_id=? AND d.status='active' AND c.status='active' AND c.deleted_at IS NULL ORDER BY d.department_name");
$s->execute([$cid]);
echo json_encode($s->fetchAll());
