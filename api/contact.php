<?php
/* Main contact form handler — ports /api/contact */
require __DIR__ . '/_lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(405, ['success' => false, 'message' => 'Method not allowed.']);
}

$firstName = clean($_POST['firstName'] ?? '');
$lastName  = clean($_POST['lastName']  ?? '');
$email     = clean($_POST['email']     ?? '');
$phone     = clean($_POST['phone']     ?? '');
$company   = clean($_POST['company']   ?? '');
$country   = clean($_POST['country']   ?? '');
$service   = clean($_POST['service']   ?? '');
$industry  = clean($_POST['industry']  ?? '');
$budget    = clean($_POST['budget']    ?? '');
$message   = clean_multiline($_POST['message'] ?? '');
$agree     = clean($_POST['agreeTerms'] ?? '');

$errors = [];
if ($firstName === '')                 $errors[] = 'First name is required.';
if ($lastName === '')                  $errors[] = 'Last name is required.';
if ($email === '' || !valid_email($email)) $errors[] = 'A valid email address is required.';
if ($phone === '')                     $errors[] = 'Phone number is required.';
if ($company === '')                   $errors[] = 'Company / organisation is required.';
if ($country === '')                   $errors[] = 'Country is required.';
if ($service === '')                   $errors[] = 'Please select a service of interest.';
if ($industry === '')                  $errors[] = 'Please select your industry / sector.';
if ($budget === '')                    $errors[] = 'Please select an approximate project budget.';
if ($message === '')                   $errors[] = 'Please describe your requirements.';
if ($agree === '')                     $errors[] = 'You must agree to the Privacy Policy before submitting.';

if ($errors) {
    json_out(422, ['success' => false, 'message' => implode(' ', $errors)]);
}

$subject = "New Enquiry — {$service} ({$firstName} {$lastName})";
$body = implode("\n", [
    'New enquiry submitted via the Sky Shield Defense website contact form.',
    '',
    "Name:                    {$firstName} {$lastName}",
    "Email:                   {$email}",
    'Phone:                   ' . ($phone   ?: '—'),
    'Company / Organisation:  ' . ($company ?: '—'),
    "Country:                 {$country}",
    "Service of Interest:     {$service}",
    'Industry / Sector:       ' . ($industry ?: '—'),
    'Approximate Budget:      ' . ($budget   ?: '—'),
    '',
    'Requirements:',
    $message,
]);

if (send_enquiry($subject, $body, "{$firstName} {$lastName}", $email)) {
    json_out(200, ['success' => true, 'message' => 'Thank you — your request has been received. Our team will contact you shortly.']);
}
json_out(500, ['success' => false, 'message' => 'Sorry, something went wrong. Please email us directly at info@skyshielddefense.com.']);
