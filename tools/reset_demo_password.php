<?php
// Run only from a terminal: php tools/reset_demo_password.php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}
require_once __DIR__ . '/../config/database.php';
$password = getenv('QUEUEFLOW_DEMO_PASSWORD') ?: 'QueueFlow@123';
if (strlen($password) < 8) {
    fwrite(STDERR, "Password must be at least 8 characters.\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE super_admins SET password_hash=? WHERE email='superadmin@queueflow.test'")->execute([$hash]);
    $pdo->prepare("UPDATE admins SET password_hash=? WHERE email='admin@demoservice.test'")->execute([$hash]);
    $pdo->prepare("UPDATE staff SET password_hash=? WHERE email IN ('staff1@demoservice.test','staff2@demoservice.test','staff3@demoservice.test')")->execute([$hash]);
    $pdo->commit();
    echo "Demo passwords reset. Password: {$password}\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "Reset failed: " . $e->getMessage() . "\n");
    exit(1);
}
