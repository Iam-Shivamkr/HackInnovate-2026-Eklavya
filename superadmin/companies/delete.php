<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('super_admin');
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$q = $pdo->prepare("UPDATE companies SET deleted_at=NOW(),status='inactive' WHERE id=? AND deleted_at IS NULL");
$q->execute([$id]);
flash('success', 'Company soft-deleted. Its records are retained in the database.');
redirect('/HackInnovate-Eklavya/superadmin/companies/index.php');
