<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('super_admin');

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id > 0 && in_array($action, ['read', 'replied', 'delete'], true)) {
        if ($action === 'delete') {
            $q = $pdo->prepare("DELETE FROM contact_messages WHERE id=?");
            $q->execute([$id]);
            $msg = 'Contact message deleted.';
        } else {
            $status = $action === 'replied' ? 'replied' : 'read';
            $q = $pdo->prepare("UPDATE contact_messages SET status=? WHERE id=?");
            $q->execute([$status, $id]);
            $msg = 'Message marked as ' . $status . '.';
        }
    }
}

$filter = $_GET['status'] ?? 'all';
$search = trim($_GET['q'] ?? '');
$allowedFilters = ['all', 'new', 'read', 'replied', 'archived'];
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

$counts = [
    'total' => (int)$pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn(),
    'new' => (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status='new'")->fetchColumn(),
    'read' => (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status='read'")->fetchColumn(),
    'replied' => (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status='replied'")->fetchColumn()
];

$sql = "SELECT * FROM contact_messages";
$where = [];
$params = [];
if ($filter !== 'all') {
    $where[] = "status=?";
    $params[] = $filter;
}
if ($search !== '') {
    $where[] = "(full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR subject LIKE ? OR message LIKE ?)";
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like, $like);
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY created_at DESC';
$q = $pdo->prepare($sql);
$q->execute($params);
$messages = $q->fetchAll();

$viewId = (int)($_GET['view'] ?? 0);
$viewMessage = null;
if ($viewId > 0) {
    $q = $pdo->prepare("SELECT * FROM contact_messages WHERE id=?");
    $q->execute([$viewId]);
    $viewMessage = $q->fetch() ?: null;
}

page_header('Contact Messages');
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">CUSTOMER SUPPORT</div>
        <h1>Contact messages</h1>
        <p class="muted">Review, search and update messages submitted from the website.</p>
    </div>
</div>

<?php if ($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

<div class="grid message-counts">
    <div class="card"><span class="muted">Total</span><strong><?= e((string)$counts['total']) ?></strong></div>
    <div class="card"><span class="muted">New</span><strong><?= e((string)$counts['new']) ?></strong></div>
    <div class="card"><span class="muted">Read</span><strong><?= e((string)$counts['read']) ?></strong></div>
    <div class="card"><span class="muted">Replied</span><strong><?= e((string)$counts['replied']) ?></strong></div>
</div>

<div class="card">
    <div class="message-toolbar">
        <form method="get">
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search name, email, phone or message">
            <input type="hidden" name="status" value="<?= e($filter) ?>">
            <button class="btn secondary tiny">Search</button>
        </form>
        <div class="filters">
            <?php foreach ($allowedFilters as $status): ?>
                <a class="<?= ($filter === $status ? 'active' : '') ?>" href="?status=<?= urlencode($status) ?><?= ($search !== '' ? '&q=' . urlencode($search) : '') ?>"><?= e(ucfirst($status)) ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($viewMessage): ?>
        <div class="card" style="margin-bottom:18px">
            <div class="section-title">
                <h2>Message from <?= e($viewMessage['full_name']) ?></h2><a class="btn secondary tiny" href="?status=<?= urlencode($filter) ?>&q=<?= urlencode($search) ?>">Close</a>
            </div>
            <div class="track-details">
                <p><strong>Email:</strong> <?= e($viewMessage['email']) ?></p>
                <p><strong>Phone:</strong> <?= e($viewMessage['phone'] ?: 'Not provided') ?></p>
                <p><strong>Subject:</strong> <?= e($viewMessage['subject'] ?: 'No subject') ?></p>
                <p><strong>Submitted:</strong> <?= e(date('d M Y, h:i A', strtotime($viewMessage['created_at']))) ?></p>
                <p><strong>Status:</strong> <span class="pill status-<?= e($viewMessage['status']) ?>"><?= e(ucfirst($viewMessage['status'])) ?></span></p>
            </div>
            <p class="message-view"><?= e($viewMessage['message']) ?></p>
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table>
            <tr>
                <th>Sender</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($messages as $row): ?>
                <tr>
                    <td><strong><?= e($row['full_name']) ?></strong></td>
                    <td><?= e($row['email']) ?></td>
                    <td><?= e($row['phone'] ?: '—') ?></td>
                    <td><?= e($row['subject'] ?: '—') ?></td>
                    <td><span class="pill status-<?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
                    <td><?= e(date('d M Y, h:i A', strtotime($row['created_at']))) ?></td>
                    <td class="actions-cell">
                        <a class="btn tiny secondary" href="?status=<?= urlencode($filter) ?>&q=<?= urlencode($search) ?>&view=<?= $row['id'] ?>">View</a>
                        <?php if ($row['status'] !== 'read'): ?>
                            <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $row['id'] ?>"><button class="btn tiny secondary" name="action" value="read">Mark read</button></form>
                        <?php endif; ?>
                        <?php if ($row['status'] !== 'replied'): ?>
                            <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $row['id'] ?>"><button class="btn tiny warning" name="action" value="replied">Replied</button></form>
                        <?php endif; ?>
                        <form method="post" onsubmit="return confirm('Delete this contact message permanently?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $row['id'] ?>"><button class="btn tiny danger" name="action" value="delete">Delete</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$messages): ?>
                <tr>
                    <td colspan="7" class="empty-state">No contact messages found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>