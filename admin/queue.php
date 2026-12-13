<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = require_role('admin');
$cid = (int)$u['company_id'];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['token_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $s = $pdo->prepare("SELECT * FROM tokens WHERE id=? AND company_id=?");
    $s->execute([$id, $cid]);
    $t = $s->fetch();
    if ($t) {
        if (in_array($action, ['skip', 'cancel'], true) && in_array($t['status'], ['pending', 'called'], true)) {
            $new = $action === 'skip' ? 'skipped' : 'cancelled';
            update_token_status($pdo, $t, $new, 'admin', (int)$u['id'], 'Updated by company admin');
            $msg = "{$t['token_number']} marked {$new}. Queue positions recalculate automatically.";
        } elseif (in_array($action, ['up', 'down'], true) && $t['status'] === 'pending') {
            $pdo->beginTransaction();
            try {
                $dir = $action === 'up' ? 'DESC' : 'ASC';
                $cmp = $action === 'up' ? '<' : '>';
                $q = $pdo->prepare("SELECT * FROM tokens WHERE company_id=? AND department_id=? AND counter_id <=> ? AND status='pending' AND (queue_priority {$cmp} ? OR (queue_priority=? AND queue_sequence {$cmp} ?)) ORDER BY queue_priority {$dir},queue_sequence {$dir} LIMIT 1 FOR UPDATE");
                $q->execute([$cid, $t['department_id'], $t['counter_id'], $t['queue_priority'], $t['queue_priority'], $t['queue_sequence']]);
                $neighbor = $q->fetch();
                if ($neighbor) {
                    $newPriority = $action === 'up' ? (int)$neighbor['queue_priority'] - 1 : (int)$neighbor['queue_priority'] + 1;
                    $pdo->prepare("UPDATE tokens SET queue_priority=? WHERE id=? AND company_id=?")->execute([$newPriority, $t['id'], $cid]);
                    log_event($pdo, $cid, $id, 'admin', (int)$u['id'], 'reordered', $t['status'], $t['status'], 'Moved ' . $action . ' in counter queue');
                }
                $pdo->commit();
                $msg = $neighbor ? 'Queue order updated.' : 'Token is already at that end of the queue.';
            } catch (Throwable $e) {
                $pdo->rollBack();
                $msg = 'Could not reorder queue. Please retry.';
            }
        }
    }
}
$s = $pdo->prepare("SELECT t.*,d.department_name,c.counter_name FROM tokens t JOIN departments d ON d.id=t.department_id LEFT JOIN counters c ON c.id=t.counter_id WHERE t.company_id=? AND t.status IN ('pending','called','serving','skipped','cancelled','no_show') ORDER BY t.department_id,t.counter_id,t.queue_priority,t.queue_sequence LIMIT 200");
$s->execute([$cid]);
$rows = $s->fetchAll();
page_header('Queue Operations');
?>
<div class="page-heading">
    <div>
        <h1>Queue operations</h1>
        <p class="muted">Skip or cancel a token, or move pending tokens up/down within their assigned counter.</p>
    </div><a class="btn secondary" href="/HackInnovate-Eklavya/admin/dashboard.php">Dashboard</a>
</div>
<?php if ($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<div class="card">
    <div class="table-wrap">
        <table>
            <tr>
                <th>Token</th>
                <th>Customer</th>
                <th>Department / Counter</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($rows as $r): ?><tr>
                    <td><strong><?= e($r['token_number']) ?></strong></td>
                    <td><?= e($r['customer_name']) ?><small><?= e($r['customer_mobile']) ?></small></td>
                    <td><?= e($r['department_name']) ?><small><?= e($r['counter_name']) ?></small></td>
                    <td><span class="pill status-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                    <td>
                        <form class="action-form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="token_id" value="<?= $r['id'] ?>"><?php if ($r['status'] === 'pending'): ?><button name="action" value="up" class="btn tiny secondary">↑</button><button name="action" value="down" class="btn tiny secondary">↓</button><button name="action" value="skip" class="btn tiny warning">Skip</button><button name="action" value="cancel" class="btn tiny danger">Cancel</button><?php else: ?>—<?php endif; ?></form>
                    </td>
                </tr><?php endforeach; ?>
            <?php if (!$rows): ?><tr>
                    <td colspan="5" class="empty-state">No queue records yet.</td>
                </tr><?php endif; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>