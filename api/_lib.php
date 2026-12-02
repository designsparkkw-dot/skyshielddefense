<?php
/* ============================================================
   Sky Shield Defense — shared mail + validation helpers
   Uses PHP mail() (local MTA). No SMTP password required:
   From is a domain address, mail is delivered same-domain.
   ============================================================ */

const MAIL_TO   = 'info@skyshielddefense.com';
const MAIL_FROM = 'info@skyshielddefense.com';
const FROM_NAME = 'Sky Shield Defense Website';

/* Strip CR/LF (header-injection guard) and trim. */
function clean($v): string {
    if ($v === null) return '';
    return trim(str_replace(["\r", "\n", "%0a", "%0d"], '', (string)$v));
}

/* Multiline field for the message body — strip CR injection but keep line breaks. */
function clean_multiline($v): string {
    if ($v === null) return '';
    return trim(str_replace(["\r"], '', (string)$v));
}

function valid_email(string $e): bool {
    return (bool)filter_var($e, FILTER_VALIDATE_EMAIL);
}

function json_out(int $status, array $payload): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

/*
 * Send an enquiry email. reply_name/reply_email are untrusted —
 * they are sanitised and validated before entering headers.
 */
function send_enquiry(string $subject, string $body, string $reply_name, string $reply_email): bool {
    $subject    = clean($subject);
    $reply_name = clean($reply_name);
    $reply_email = clean($reply_email);

    $headers   = [];
    $headers[] = 'From: ' . FROM_NAME . ' <' . MAIL_FROM . '>';
    if ($reply_email !== '' && valid_email($reply_email)) {
        // Encode the display name so stray characters can't break the header.
        $enc = '=?UTF-8?B?' . base64_encode($reply_name) . '?=';
        $headers[] = 'Reply-To: ' . $enc . ' <' . $reply_email . '>';
    }
    $headers[] = 'X-Mailer: Sky Shield Defense Website';
    $headers[] = 'Content-Type: text/plain; charset=utf-8';

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

    return @mail(MAIL_TO, $encodedSubject, $body, implode("\r\n", $headers), '-f' . MAIL_FROM);
}
