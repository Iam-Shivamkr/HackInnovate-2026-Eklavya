<?php
$page_title = "QueueFlow | Smart Digital Queue";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="Skip the waiting. Register for a digital queue token and track your turn in real time.">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a>
  <nav><a href="#how">How it works</a><a href="status.php">Check status</a><a class="btn btn-small" href="register.php">Get a token</a></nav>
</header>
<main>
  <section class="hero wrap">
    <div class="hero-copy">
      <span class="eyebrow"><i></i> SMART DIGITAL QUEUE MANAGEMENT</span>
      <h1>Your time matters.<br><em>Your turn is next.</em></h1>
      <p>Register in seconds, get your digital token, and follow your queue without standing in line.</p>
      <div class="hero-actions"><a class="btn" href="register.php">Register for a token <span>↗</span></a><a class="btn btn-ghost" href="status.php">Track my queue</a></div>
      <div class="trust-line"><span class="avatar-stack"><b>Q</b><b>+</b><b>✓</b></span><span>Simple registration · Live queue updates</span></div>
    </div>
    <div class="ticket-scene" aria-label="Illustration of a digital queue ticket">
      <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
      <div class="ticket-card">
        <div class="ticket-top"><span class="mini-brand">Q / QUEUEFLOW</span><span class="live-dot">● LIVE</span></div>
        <div class="ticket-label">YOUR QUEUE TOKEN</div><div class="ticket-number">A-024</div>
        <div class="ticket-divider"></div>
        <div class="ticket-meta"><span>DEPARTMENT<strong>General</strong></span><span>PEOPLE AHEAD<strong>03</strong></span></div>
        <div class="ticket-progress"><span></span></div><div class="ticket-foot">Your turn is getting closer.</div>
      </div>
      <div class="float-chip chip-one">✓ Registration confirmed</div><div class="float-chip chip-two">⌁ Queue updates</div>
    </div>
  </section>
  <section class="feature-strip wrap"><div><strong>01</strong><span>Register online</span></div><div><strong>02</strong><span>Receive your token</span></div><div><strong>03</strong><span>Track your position</span></div></section>
  <section class="how-section wrap" id="how">
    <div class="section-heading"><span class="eyebrow">A BETTER WAY TO WAIT</span><h2>Three steps. <em>Zero guesswork.</em></h2><p>Everything you need, right from your phone.</p></div>
    <div class="steps"><article><span>01</span><h3>Tell us what you need</h3><p>Choose a category and department, then enter your contact details.</p></article><article><span>02</span><h3>Get your digital token</h3><p>Your serial token is generated and your ticket is ready to print or save.</p></article><article><span>03</span><h3>Follow your turn</h3><p>Check the live queue using your token number and registered mobile.</p></article></div>
  </section>
  <section class="cta wrap"><div><span class="eyebrow">READY WHEN YOU ARE</span><h2>Make waiting a thing of the past.</h2></div><a class="btn btn-light" href="register.php">Get your token <span>↗</span></a></section>
</main>
<footer class="site-footer wrap"><a class="brand" href="index.php"><span class="brand-mark">Q</span><span>Queue<span class="brand-accent">Flow</span></span></a><span>Smart Digital Queue & Appointment Management</span><span>© <?= date('Y') ?> QueueFlow</span></footer>
<script src="assets/js/main.js"></script>
</body></html>