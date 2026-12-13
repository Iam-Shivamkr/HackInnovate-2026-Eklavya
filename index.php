<?php
require_once __DIR__ . '/includes/bootstrap.php';
page_header('Smart Digital Queue Management', true);
?>
<section class="marketing-hero">
  <div class="hero-copy">
    <div class="eyebrow">A SMARTER WAY TO WAIT</div>
    <h1>Skip the line.<br><span>Keep your time.</span></h1>
    <p>QueueFlow helps service centres, clinics, campuses and businesses manage customer queues with digital tokens and clear live status.</p>
    <div class="actions"><a class="btn primary" href="/HackInnovate-Eklavya/public/register.php">Get your token <span>→</span></a><a class="btn hero-outline" href="/HackInnovate-Eklavya/public/track.php">Track your token</a></div>
    <div class="hero-proof"><span>✓ No customer login</span><span>✓ Automatic counter assignment</span><span>✓ Printable token receipt</span></div>
  </div>
  <div class="hero-visual" data-three-queue>
    <div class="visual-glow"></div>
    <div class="mock-window">
      <div class="mock-top"><i></i><i></i><i></i><span>QueueFlow · Live queue</span></div>
      <div class="mock-content">
        <div class="mock-kicker">YOUR SERVICE QUEUE</div>
        <div class="mock-token">A-024</div>
        <div class="mock-status"><b></b> Waiting for your turn</div>
        <div class="mock-stats">
          <div><small>Position</small><strong>03</strong></div>
          <div><small>Est. wait</small><strong>10 min</strong></div>
        </div>
        <div class="mock-progress"><span></span></div>
        <div class="mock-foot">Counter 02 <span>Updated just now</span></div>
      </div>
    </div>
    <div class="floating-chip">✓ Token confirmed</div>
  </div>
</section>
<section class="section-block" id="why-us">
  <div class="section-heading">
    <div class="eyebrow">WHY QUEUEFLOW</div>
    <h2>Waiting should not waste your day.</h2>
    <p>Give customers clarity and give your team a smoother way to serve.</p>
  </div>
  <div class="grid three feature-grid">
    <article class="card feature-card">
      <div class="icon">01</div>
      <h3>Digital tokens</h3>
      <p>Customers register without creating an account and receive a unique token.</p>
    </article>
    <article class="card feature-card">
      <div class="icon">02</div>
      <h3>Smart counter assignment</h3>
      <p>Available counters are selected automatically using their active queue workload.</p>
    </article>
    <article class="card feature-card">
      <div class="icon">03</div>
      <h3>Live queue visibility</h3>
      <p>Customers can check status, queue position and estimated waiting time.</p>
    </article>
  </div>
</section>
<section class="section-block process-section" id="how-it-works">
  <div class="section-heading">
    <div class="eyebrow">SIMPLE PROCESS</div>
    <h2>Three steps. A better visit.</h2>
    <p>From registration to service, keep every step clear.</p>
  </div>
  <div class="process-grid">
    <div><span>01</span>
      <h3>Choose your service</h3>
      <p>Select a company and department.</p>
    </div>
    <div><span>02</span>
      <h3>Get your token</h3>
      <p>Enter your details and receive a printable receipt.</p>
    </div>
    <div><span>03</span>
      <h3>Track your turn</h3>
      <p>Follow your queue status before reaching the counter.</p>
    </div>
  </div>
</section>
<section class="cta-band">
  <div>
    <div class="eyebrow">READY WHEN YOU ARE</div>
    <h2>Your next visit can be simpler.</h2>
    <p>Join the queue digitally and make your time count.</p>
  </div><a class="btn primary" href="/HackInnovate-Eklavya/public/register.php">Get a queue token →</a>
</section>
<section class="section-block contact-section" id="contact">
  <div class="contact-copy">
    <div class="eyebrow">GET IN TOUCH</div>
    <h2>Let’s make queues work better.</h2>
    <p>Have a question about QueueFlow or want to bring your organisation on board? Send us a message.</p>
    <div class="contact-detail"><span>✉</span>
      <div><strong>Platform support</strong><small>Use the contact form and our team can follow up.</small></div>
    </div>
  </div>
  <form class="card contact-form" id="contactForm" method="post" action="/HackInnovate-Eklavya/public/contact-submit.php"><?php show_flash(); ?><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Your name<input name="full_name" required maxlength="120"></label><label>Email address<input name="email" type="email" required maxlength="190"></label><label>Phone (optional)<div class="phone-field"><span>+91</span><input id="contactPhone" name="phone" inputmode="numeric" autocomplete="tel-national" maxlength="10" pattern="[6-9][0-9]{9}" placeholder="10-digit mobile number" aria-describedby="phoneHelp"></div><small id="phoneHelp">Enter exactly 10 digits beginning with 6, 7, 8 or 9.</small></label><label>Subject<input name="subject" maxlength="180"></label><label>Message<textarea name="message" rows="4" required maxlength="3000"></textarea></label><button class="btn primary">Send message →</button></form>
</section>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const phone = document.getElementById("contactPhone");
    const form = document.getElementById("contactForm");
    if (!phone || !form) return;
    phone.addEventListener("input", function() {
      phone.value = phone.value.replace(/[^0-9]/g, "").slice(0, 10);
    });
    phone.addEventListener("blur", function() {
      if (phone.value && !/^[6-9][0-9]{9}$/.test(phone.value)) {
        phone.setCustomValidity("Enter exactly 10 digits beginning with 6, 7, 8 or 9.");
      } else phone.setCustomValidity("");
    });
    form.addEventListener("submit", function(event) {
      if (phone.value && !/^[6-9][0-9]{9}$/.test(phone.value)) {
        event.preventDefault();
        phone.setCustomValidity("Enter exactly 10 digits beginning with 6, 7, 8 or 9.");
        phone.reportValidity();
      }
    });
  });
</script>
<?php page_footer(true); ?>