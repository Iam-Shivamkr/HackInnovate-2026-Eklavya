<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('super_admin');
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$q = $pdo->prepare("SELECT company_name FROM companies WHERE id=? AND deleted_at IS NOT NULL");
$q->execute([$id]);
$name = $q->fetchColumn();
if ($name) {
    $del = $pdo->prepare("DELETE FROM companies WHERE id=? AND deleted_at IS NOT NULL");
    $del->execute([$id]);
    flash('success', 'Company and related records permanently deleted.');
} else flash('error', 'Only archived companies can be permanently deleted.');
redirect('/HackInnovate-Eklavya/superadmin/companies/archived.php');
