<?php
require_once __DIR__ . '/../includes/bootstrap.php';
verify_csrf();

$name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$phoneDigits = preg_replace('/\D/', '', $phone);
if (str_starts_with($phoneDigits, '91') && strlen($phoneDigits) === 12) {
    $phoneDigits = substr($phoneDigits, 2);
}

if ($name === '' || mb_strlen($name) > 120) {
    flash('error', 'Please enter a valid name.');
    redirect('/HackInnovate-Eklavya/#contact');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    flash('error', 'Please enter a valid email address.');
    redirect('/HackInnovate-Eklavya/#contact');
}
if ($phoneDigits !== '' && !preg_match('/^[6-9][0-9]{9}$/', $phoneDigits)) {
    flash('error', 'Phone number must contain exactly 10 digits beginning with 6, 7, 8 or 9.');
    redirect('/HackInnovate-Eklavya/#contact');
}
if (strlen($message) < 5 || strlen($message) > 3000) {
    flash('error', 'Message must be between 5 and 3000 characters.');
    redirect('/HackInnovate-Eklavya/#contact');
}

$phoneToSave = $phoneDigits === '' ? null : '+91' . $phoneDigits;
$q = $pdo->prepare("INSERT INTO contact_messages(full_name,email,phone,subject,message,status) VALUES(?,?,?,?,?,'new')");
$q->execute([$name, $email, $phoneToSave, $subject === '' ? null : $subject, $message]);
flash('success', 'Thanks for contacting QueueFlow. Your message has been received.');
redirect('/HackInnovate-Eklavya/#contact');
