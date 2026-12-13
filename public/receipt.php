<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$id = (int)($_GET['id'] ?? 0);
$mobile = trim($_GET['mobile'] ?? '');
$s = $pdo->prepare("SELECT t.*,c.company_name,d.department_name,co.counter_name,co.counter_code,cs.average_service_minutes FROM tokens t JOIN companies c ON c.id=t.company_id JOIN departments d ON d.id=t.department_id LEFT JOIN counters co ON co.id=t.counter_id JOIN company_settings cs ON cs.company_id=t.company_id WHERE t.id=? AND t.customer_mobile=?");
$s->execute([$id, $mobile]);
$t = $s->fetch();
if (!$t) {
  http_response_code(404);
  exit('Receipt not found.');
}
$position = 0;
if (in_array($t['status'], ['pending', 'called'], true)) {
  $pos = $pdo->prepare("SELECT COUNT(*)+1 FROM tokens p WHERE p.company_id=? AND p.department_id=? AND p.counter_id <=> ? AND p.status IN ('pending','called') AND (p.queue_priority<? OR (p.queue_priority=? AND p.queue_sequence<?))");
  $pos->execute([$t['company_id'], $t['department_id'], $t['counter_id'], $t['queue_priority'], $t['queue_priority'], $t['queue_sequence']]);
  $position = (int)$pos->fetchColumn();
}
$wait = max(0, ($position - 1) * (int)$t['average_service_minutes']);
page_header('Token Receipt', true);
?>
<div class="receipt card" id="receipt">
  <div class="receipt-brand"><span class="brand-mark">Q</span>
    <div><strong>QueueFlow</strong><small>Digital Queue Receipt</small></div>
  </div>
  <div class="receipt-company"><?= e($t['company_name']) ?></div>
  <div class="receipt-token-wrap">
    <div class="receipt-token" id="queueToken"><?= e($t['token_number']) ?></div><button type="button" class="btn secondary copy-token-btn no-print" id="copyTokenButton" data-token="<?= e($t['token_number']) ?>" aria-label="Copy token number">⧉ Copy token</button>
  </div>
  <div class="muted">Your queue token</div>
  <div class="grid two receipt-data">
    <div><small>Customer</small><strong><?= e($t['customer_name']) ?></strong></div>
    <div><small>Mobile</small><strong><?= e($t['customer_mobile']) ?></strong></div>
    <div class="span-2"><small>Customer message</small><strong><?= e($t['customer_message'] ?: 'No message provided') ?></strong></div>
    <div><small>Department</small><strong><?= e($t['department_name']) ?></strong></div>
    <div><small>Assigned counter</small><strong><?= e($t['counter_name']) ?></strong></div>
    <div><small>Queue position</small><strong><?= $position ?></strong></div>
    <div><small>Estimated wait</small><strong><?= $wait ?> min</strong></div>
    <div><small>Generated</small><strong><?= e($t['created_at']) ?></strong></div>
    <div><small>Status</small><strong><?= e($t['status']) ?></strong></div>
  </div>
  <p class="receipt-print-name">Customer: <?= e($t['customer_name']) ?> · Token: <?= e($t['token_number']) ?></p>
  <p class="tiny muted">Keep this receipt. Use your token number and mobile number to track your queue.</p>
</div>
<div class="actions no-print receipt-actions"><button class="btn primary" onclick="printReceipt()">Print / Save as PDF</button><a class="btn secondary" href="/HackInnovate-Eklavya/public/track.php">Track token</a><a class="btn secondary" href="/HackInnovate-Eklavya/">Home</a></div>
<style>
  .receipt-actions {
    justify-content: center;
  }

  .receipt-actions .btn {
    width: auto;
  }

  .receipt-print-name {
    display: none
  }

  @media print {
    body {
      background: #fff
    }

    .sidebar,
    .app-topbar,
    .public-topbar,
    .footer,
    .no-print {
      display: none !important
    }

    .app-shell,
    .app-main {
      display: block !important
    }

    .container {
      max-width: 100%;
      padding: 0
    }

    .receipt {
      box-shadow: none;
      border: 1px solid #ddd;
      max-width: 720px;
      margin: 0 auto
    }

    .receipt-data {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .receipt-data .span-2 {
      grid-column: span 2;
    }

    .receipt-print-name {
      display: block;
      text-align: center;
      font-weight: 700
    }
  }
</style>
<script>
  const originalReceiptTitle = document.title;

  function printReceipt() {
    const tokenElement = document.getElementById("queueToken");
    const token = tokenElement ? tokenElement.textContent.trim() : "receipt";
    document.title = "QueueFlow-Token-" + token.replace(/[^A-Za-z0-9_-]/g, "_");
    window.print();
  }

  window.addEventListener("afterprint", function() {
    document.title = originalReceiptTitle;
  });

  document.addEventListener("DOMContentLoaded", function() {
    const button = document.getElementById("copyTokenButton");
    if (!button) return;
    button.addEventListener("click", async function() {
      const token = button.dataset.token || "";
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(token);
        } else {
          const input = document.createElement("textarea");
          input.value = token;
          input.setAttribute("readonly", "");
          input.style.position = "fixed";
          input.style.opacity = "0";
          document.body.appendChild(input);
          input.select();
          document.execCommand("copy");
          input.remove();
        }
        button.textContent = "✓ Copied";
        setTimeout(function() {
          button.textContent = "⧉ Copy token";
        }, 1600);
      } catch (e) {
        button.textContent = "Copy failed";
        setTimeout(function() {
          button.textContent = "⧉ Copy token";
        }, 1600);
      }
    });
  });
</script>
<?php page_footer(true); ?>