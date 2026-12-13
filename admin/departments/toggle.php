<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$u = require_role('admin');
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? 'inactive';
if (!in_array($status, ['active', 'inactive'], true)) $status = 'inactive';
$q = $pdo->prepare("UPDATE departments SET status=? WHERE id=? AND company_id=?");
$q->execute([$status, $id, $u['company_id']]);
flash('success', 'Department status updated.');
redirect('/HackInnovate-Eklavya/admin/departments/index.php');
