<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('super_admin');
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$q = $pdo->prepare("UPDATE companies SET deleted_at=NULL,status='active' WHERE id=? AND deleted_at IS NOT NULL");
$q->execute([$id]);
flash('success', 'Company restored and reactivated.');
redirect('/HackInnovate-Eklavya/superadmin/companies/archived.php');
