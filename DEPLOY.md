# Sky Shield Defense — PHP/HTML build

This is the **PHP + static HTML** version of the site. No Node.js, no build
step, no `npm`. It runs on any standard Apache/LiteSpeed shared hosting
(including Hostinger's regular web hosting).

## What replaced the Node app

| Former `server.js` behaviour        | Now handled by |
|-------------------------------------|----------------|
| Security headers                    | `.htaccess` |
| Force https + www (301)             | `.htaccess` |
| Clean URLs (`/protect` etc.)        | `.htaccess` rewrite |
| `.html` → clean URL (301)           | `.htaccess` rewrite |
| gzip, cache-control                 | `.htaccess` |
| 404 page                            | `.htaccess` + `404.html` |
| `POST /api/contact`                 | `api/contact.php` |
| `POST /api/lead`                    | `api/lead.php` |
| `POST /api/chat` (FAQ bot)          | `api/chat.php` |

The front-end (`js/main.js`) still posts to `/api/contact`, `/api/lead`,
`/api/chat` — those paths are rewritten to the PHP files, so no JS change
was needed.

## Email

The contact/lead forms send with PHP's built-in `mail()` — mail goes to
`info@skyshielddefense.com`, which is on the same domain/server, so no SMTP
username or password is stored anywhere. `From:` is the domain address and
`Reply-To:` is the enquirer.

If you ever move the mailbox off this host and need authenticated SMTP,
switch the `send_enquiry()` function in `api/_lib.php` to PHPMailer — that is
the only file that would change.

## Deploy to Hostinger (regular hosting)

1. In hPanel, make sure the website's document root is `public_html`.
2. Upload the **contents** of this folder into `public_html/`
   (via hPanel File Manager → Upload, or SFTP). Include the hidden
   `.htaccess` file — enable "show hidden files" in the File Manager.
3. Confirm PHP is set to 8.0+ (hPanel → Advanced → PHP Configuration).
4. Visit the site and submit the contact form to confirm mail delivery.

That's it — no `npm install`, no Node app to start.

## Requirements

- Apache or LiteSpeed with `mod_rewrite` and `mod_headers` (Hostinger has both)
- PHP 8.0 or newer
- `mail()` enabled (default on Hostinger shared hosting)
