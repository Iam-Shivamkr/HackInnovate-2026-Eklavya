<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$t = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $number = trim($_POST['token_number'] ?? '');
    $mobile = preg_replace('/[\s()-]/', '', trim($_POST['mobile'] ?? ''));
    if (preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
        $mobile = '+91' . $mobile;
    } elseif (!preg_match('/^\+91[6-9][0-9]{9}$/', $mobile)) {
        $error = 'Enter a valid 10-digit Indian mobile number.';
    }

    if (!$error) {
        $s = $pdo->prepare("SELECT t.*,c.company_name,d.department_name,co.counter_name,cs.average_service_minutes FROM tokens t JOIN companies c ON c.id=t.company_id JOIN departments d ON d.id=t.department_id LEFT JOIN counters co ON co.id=t.counter_id JOIN company_settings cs ON cs.company_id=t.company_id WHERE t.token_number=? AND t.customer_mobile=? AND c.deleted_at IS NULL ORDER BY t.id DESC LIMIT 1");
        $s->execute([$number, $mobile]);
        $t = $s->fetch();
        if (!$t) $error = 'We could not find this token. Please check the token number and mobile number.';
    }
}
page_header('Track Your Token', true);
?>
<div class="track-hero">
    <div class="eyebrow">CUSTOMER QUEUE STATUS</div>
    <h1>Track your token.</h1>
    <p>Enter your token number and registered mobile number to see your latest queue position.</p>
</div>
<div class="track-layout">
    <form class="card auth-card track-form" method="post">
        <h2>Find your queue</h2><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><label>Token number<input name="token_number" required placeholder="QF-1-261213-0001" value="<?= e($_POST['token_number'] ?? '') ?>"></label><label>Mobile number<div class="phone-field"><span>+91</span><input name="mobile" required inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10" placeholder="10-digit mobile number" value="<?= e(substr(preg_replace('/\D+/', '', $_POST['mobile'] ?? ''), -10)) ?>"></div></label><button class="btn primary full">Track token →</button>
        <p class="tiny muted">Enter the same 10-digit number you used when registering.</p>
    </form>
    <?php if ($t):
        $p = $pdo->prepare("SELECT COUNT(*)+1 FROM tokens x WHERE x.company_id=? AND x.department_id=? AND x.counter_id <=> ? AND x.status IN ('pending','called') AND (x.queue_priority<? OR (x.queue_priority=? AND x.queue_sequence<?))");
        $p->execute([$t['company_id'], $t['department_id'], $t['counter_id'], $t['queue_priority'], $t['queue_priority'], $t['queue_sequence']]);
        $position = in_array($t['status'], ['pending', 'called'], true) ? (int)$p->fetchColumn() : 0;
        $wait = $position ? max(0, ($position - 1) * (int)$t['average_service_minutes']) : 0; ?>
        <div class="card track-result" id="live-card" data-token="<?= e($t['token_number']) ?>" data-mobile="<?= e($t['customer_mobile']) ?>">
            <div class="section-title">
                <div>
                    <div class="eyebrow"><?= e($t['company_name']) ?></div>
                    <h2><?= e($t['token_number']) ?></h2>
                </div><span class="pill status-<?= e($t['status']) ?>" id="live-status"><?= e($t['status']) ?></span>
            </div>
            <div class="grid two stats">
                <div class="stat"><span>Your queue position</span><strong id="live-position"><?= $position ?: '—' ?></strong></div>
                <div class="stat"><span>Estimated waiting time</span><strong id="live-wait"><?= $position ? $wait . ' min' : '—' ?></strong></div>
            </div>
            <div class="track-details">
                <p><strong>Department:</strong> <?= e($t['department_name']) ?></p>
                <p><strong>Assigned counter:</strong> <?= e($t['counter_name']) ?></p>
                <p><strong>Customer:</strong> <?= e($t['customer_name']) ?></p>
            </div><?php if ($t['customer_message']): ?><div class="receipt-note"><?= e($t['customer_message']) ?></div><?php endif; ?><a class="btn secondary" href="/HackInnovate-Eklavya/public/receipt.php?id=<?= $t['id'] ?>&mobile=<?= urlencode($t['customer_mobile']) ?>">View token receipt</a>
            <p class="tiny muted"><span class="live-dot"></span>Automatically refreshes every 10 seconds.</p>
        </div>
        <script>
            const liveCard = document.getElementById('live-card');
            async function refreshQueueStatus() {
                try {
                    const u = '/HackInnovate-Eklavya/api/track.php?token=' + encodeURIComponent(liveCard.dataset.token) + '&mobile=' + encodeURIComponent(liveCard.dataset.mobile);
                    const r = await fetch(u, {
                        cache: 'no-store'
                    });
                    if (!r.ok) return;
                    const d = await r.json();
                    document.getElementById('live-status').textContent = d.status;
                    document.getElementById('live-status').className = 'pill status-' + d.status;
                    document.getElementById('live-position').textContent = d.position || '—';
                    document.getElementById('live-wait').textContent = d.position ? d.wait_minutes + ' min' : '—';
                } catch (e) {}
            }
            setInterval(refreshQueueStatus, 10000);
        </script>
    <?php else: ?>
        <div class="track-info card">
            <div class="icon">?</div>
            <h3>How to track?</h3>
            <p>Find the token number on your printed receipt. Enter it with the same mobile number you used during registration.</p>
        </div>
    <?php endif; ?>
</div>
<?php page_footer(true); ?>