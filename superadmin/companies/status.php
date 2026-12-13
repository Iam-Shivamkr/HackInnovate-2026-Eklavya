<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('super_admin');
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? 'inactive';
if (!in_array($status, ['active', 'inactive', 'suspended'], true)) $status = 'inactive';
$q = $pdo->prepare("UPDATE companies SET status=? WHERE id=? AND deleted_at IS NULL");
$q->execute([$status, $id]);
flash('success', 'Company status updated.');
redirect('/HackInnovate-Eklavya/superadmin/companies/index.php');
