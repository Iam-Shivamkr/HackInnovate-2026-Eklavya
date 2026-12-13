<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$companies = $pdo->query("SELECT id,company_name,company_code FROM companies WHERE status='active' AND deleted_at IS NULL ORDER BY company_name")->fetchAll();
page_header('Get a Token', true);
?>
<div class="registration-wrap">
    <div class="page-heading">
        <div>
            <div class="eyebrow">CUSTOMER ACCESS · NO LOGIN</div>
            <h1>Get your queue token</h1>
            <p class="muted">Enter your details. QueueFlow will assign an available counter automatically.</p>
        </div>
    </div>
    <form class="card form-grid registration-form" id="registrationForm" method="post" action="/HackInnovate-Eklavya/public/create-token.php">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label class="span-2">Company<select name="company_id" id="company" required>
                <option value="">Choose company</option><?php foreach ($companies as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['company_name']) ?> (<?= e($c['company_code']) ?>)</option><?php endforeach; ?>
            </select></label>
        <label class="span-2">Department<select name="department_id" id="department" required>
                <option value="">Choose company first</option>
            </select></label>
        <label>Customer name<input name="customer_name" required maxlength="120"></label>
        <label>Mobile number<div class="phone-field"><span>+91</span><input id="customerMobile" name="customer_mobile" required inputmode="numeric" maxlength="10" pattern="[6-9][0-9]{9}" placeholder="10-digit mobile number"></div><small>Enter exactly 10 digits. +91 is added automatically.</small></label>
        <label class="span-2">Email (optional)<input type="email" name="customer_email"></label><label class="span-2">Message / Service note (optional)<textarea name="customer_message" rows="3" maxlength="500" placeholder="Tell the service team what you need (max 500 characters)"></textarea></label>
        <div class="span-2"><button class="btn primary">Generate token & receipt</button></div>
    </form>
    <script>
        const company = document.getElementById('company'),
            dept = document.getElementById('department');
        const mobile = document.getElementById('customerMobile');
        mobile.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });
        company.addEventListener('change', async () => {
            dept.innerHTML = '<option>Loading…</option>';
            try {
                const r = await fetch('/HackInnovate-Eklavya/public/departments.php?company_id=' + encodeURIComponent(company.value));
                const data = await r.json();
                dept.innerHTML = '<option value="">Choose department</option>';
                data.forEach(x => dept.add(new Option(x.department_name, x.id)));
            } catch (e) {
                dept.innerHTML = '<option value="">Could not load departments</option>'
            }
        });
    </script>
</div>
<?php page_footer(true); ?>