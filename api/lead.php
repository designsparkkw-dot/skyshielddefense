<?php
/* Quick lead-capture popup handler — ports /api/lead */
require __DIR__ . '/_lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(405, ['success' => false, 'message' => 'Method not allowed.']);
}

$name     = clean($_POST['name']     ?? '');
$email    = clean($_POST['email']    ?? '');
$company  = clean($_POST['company']  ?? '');
$phone    = clean($_POST['phone']    ?? '');
$interest = clean($_POST['interest'] ?? '');
$source   = clean($_POST['source']   ?? '');
$tracking = clean($_POST['tracking'] ?? '');
$message  = clean_multiline($_POST['message'] ?? '');

$errors = [];
if ($name === '')                           $errors[] = 'Name is required.';
if ($email === '' || !valid_email($email))  $errors[] = 'A valid email address is required.';
if ($errors) {
    json_out(422, ['success' => false, 'message' => implode(' ', $errors)]);
}

$subject = $source ? "New Lead — {$source} ({$name})" : "New Website Lead — {$name}";

$lines = [
    $source
        ? "A visitor submitted the lead form on the {$source} landing page."
        : 'A visitor submitted the quick lead-capture popup on the Sky Shield Defense website.',
    '',
    "Name:                    {$name}",
    "Email:                   {$email}",
    'Company / Organisation:  ' . ($company ?: '—'),
    'Phone:                   ' . ($phone   ?: '—'),
];
if ($interest) $lines[] = "Interested In:           {$interest}";
if ($tracking) $lines[] = "Ad Click Data:           {$tracking}";
if ($message)  $lines[] = "\nProject Details:\n{$message}";

if (send_enquiry($subject, implode("\n", $lines), $name, $email)) {
    json_out(200, ['success' => true, 'message' => 'Thank you — our team will reach out shortly.']);
}
json_out(500, ['success' => false, 'message' => 'Sorry, something went wrong. Please try again or email info@skyshielddefense.com.']);
