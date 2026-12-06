# HKCT CT Single Sign-On Portal — Final Project (Part I + Part II)

A front-end reproduction of the HKCT CT Single Sign-On Portal and its Blackboard
flow, extended with PHP + XML dynamic features for Part II.

* **Group:** Group (TBC)
* **Members:** HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
* **Student IDs:** TBC — fill in before submission (also update the header
  comment of each file).
* **Date:** 3 December 2026
* **Reference site:** HKCT CT Single Sign-On Portal → Blackboard Learn

## 1. How to run

1. Copy the `project` folder into `C:\xampp\htdocs\` (for example as `hkct`).
2. Start **Apache** in the XAMPP control panel.
3. Open <http://localhost/hkct/login.php>.
4. Log in with the demo account shown on the login page:

   | Email | Password |
   | --- | --- |
   | `yuwinghim@student.hkct.edu.hk` | `Hkct@2026` |

   The other demo accounts use `Student123`
   (`hochunhin@`, `khanmuhammad@`, `ngkingyan@student.hkct.edu.hk`).

Alternatively run PHP's built-in server from this folder:

```bash
C:\xampp\php\php.exe -S 127.0.0.1:8000
```

then open <http://127.0.0.1:8000/login.php>.

> **Forgot-password email:** `forgot.php` sends the six-digit code through
> PHPMailer + Gmail SMTP (`includes/mailer.php`). Put your Gmail address and
> Google App Password in `includes/mail_config.local.php` — see section 8. If
> the SMTP send fails, the code is displayed on screen as a demo fallback.

## 2. Demo flow

```
login.php  →  index.php (SSO portal)  →  activities.php (Blackboard 活動)
           →  courses.php (課程)       →  content.php?course=1 (課程內容)
           →  homework.php?id=100 (功課詳情)
```

FAQ and Contact are integrated at the bottom of `index.php` (same SSO shell)
and are also available as full pages, `faq.php` and `contact.php`.

### Account actions

* **Create an account:** on `login.php` click **「還沒有帳戶？立即建立帳戶」**
  (there is also a 「建立帳戶」 link in the panel footer, or open
  `register.php` directly). Fill in name, student ID, school Gmail and a
  password that has 8+ characters with upper case, lower case and a digit.
  The account is written to `users.xml`; log in with the new email afterwards.
  While already signed in, `register.php` redirects to the portal — log out
  first to create another account.
* **Log out:** SSO pages — avatar menu (top-right) → **登出**, or the footer
  link. Blackboard pages — **登出** at the bottom of the left navigation rail;
  course-content/assignment pages — **登出** in the dark top bar. Every option
  ends at `login.php`.

## 3. Page map (8 required pages + flow pages)

| Required page | File | Dynamic feature (Part II) |
| --- | --- | --- |
| Home / SSO portal | `index.php` | My Apps read from `data/apps.xml`; integrated FAQ + contact form |
| Login | `login.php` | Two-step email + password check against `data/users.xml`, session |
| Register | `register.php` | Full validation, duplicate email check, bcrypt hash, writes `users.xml` |
| Forgot password | `forgot.php` | Emails a six-digit code, verifies it, resets the password in XML |
| Item (listing) | `activities.php` | Activity schedule read from `data/activities.xml`, status/course filter |
| Item detail | `homework.php?id=` | One assignment from XML: due date, group members, grade, attempts |
| FAQ | `faq.php` + portal section | Questions read from `data/faq.xml` |
| Contact | `contact.php` + portal section | Validated form appended to `data/messages.xml` |

Extra flow pages: `courses.php` (course list + due-date rail), `content.php`
(course content), `activity.php` (legacy redirect), `logout.php`.

## 4. Folder structure

```
project/
├── img/            images and application icons
├── css/            style.css, auth.css, sso.css, blackboard.css, course.css
├── js/             auth.js, sso.js, blackboard.js
├── data/           users.xml, apps.xml, courses.xml, activities.xml,
│                   content.xml, faq.xml, messages.xml
├── includes/       config, functions, auth, mailer, layout partials
│                   mail_config.example.php (template, safe to commit)
│                   mail_config.local.php (your Gmail secret, git-ignored)
├── vendor/         PHPMailer + Composer autoloader
├── composer.json   PHPMailer dependency
├── composer.lock   locked dependency version
├── *.php           pages
├── .gitignore
└── README.md
```

## 5. XML "database" design

| File | Root | Records | Key fields |
| --- | --- | --- | --- |
| `users.xml` | `users` | `user` | `name`, `email`, `student_id`, `password` (bcrypt), `created_at` |
| `apps.xml` | `apps` | `app` | `name`, `category`, `icon`, `url`, `description` |
| `courses.xml` | `courses` | `course` | `code`, `title`, `term`, `banner`, `teachers`, `instructors` |
| `activities.xml` | `activities` | `item` | course, `title`, `due`, `due_display`, group, members, scores |
| `content.xml` | `contents` | `item` | course, type, title, due, assignment link |
| `faq.xml` | `faqs` | `faq` | `question`, `answer`, `category` |
| `messages.xml` | `messages` | `message` | `name`, `email`, `subject`, `message`, `date` |

All reads/writes go through `includes/functions.php` (SimpleXML for reading,
DOMDocument for writing), so no page copies XML code. Passwords are never stored
in plain text; input is validated on both the client (`js/auth.js`) and the
server, and output is escaped with `htmlspecialchars`.

## 6. Validation rules

* **Name:** 2–60 characters, letters/spaces/`.'-` only.
* **Student ID:** optional 0–2 letters + 6–10 digits (e.g. `s2026001`).
* **Email:** standard format and one of `student.hkct.edu.hk`,
  `student.ctihe.edu.hk`, `gmail.com`; duplicates are rejected.
* **Password:** at least 8 characters with an uppercase letter, a lowercase
  letter and a digit; the two entries must match.
* **Contact:** name, valid email, subject ≤ 120 characters, message 10–2000
  characters.

CSRF tokens protect every state-changing form, and session IDs are regenerated
after login.

## 7. Administrator: editing login accounts

Accounts live in **`data/users.xml`**. Each `<user>` is one login record:

```xml
<user id="5">
  <name>CHAN TAI MAN</name>
  <email>chantaiman@student.hkct.edu.hk</email>
  <student_id>s2026005</student_id>
  <password>$2y$12$................................</password>
  <created_at>2026-12-03 10:00</created_at>
</user>
```

1. **Back up** the file first (copy it to `users.backup.xml` outside the web root).
2. **Name / email / student ID:** edit the text directly. Keep `email`
   lowercase and unique, keep `id` unique, and keep the file UTF-8 encoded.
3. **Password:** never paste a plain password. Generate a bcrypt hash with the
   PHP CLI and paste the whole output between `<password>` and `</password>`:

   ```bat
   C:\xampp\php\php.exe -r "echo password_hash('NewPass123', PASSWORD_DEFAULT), PHP_EOL;"
   ```

   It prints something like `$2y$12$4NVu...`; copy that entire string.
4. **Add an account:** copy the block above, give it the next `id` and fill in
   the fields. **Delete an account:** remove its whole `<user>` block.
5. **Check the XML is still well formed** before testing the site:

   ```bat
   C:\xampp\php\php.exe -r "simplexml_load_file('C:/xampp/htdocs/hkct/data/users.xml') or exit('XML error');"
   ```

6. **Sessions:** the user name is cached in the session, so the affected user
   should log out and in again. Changing or deleting a password does not end
   existing sessions; to force everyone to sign in again, increase
   `SESSION_VERSION` in `includes/config.php`.

Alternatively, use the site itself: `register.php` creates a validated account,
and `forgot.php` resets a password through the email code. Direct XML editing is
the "admin" route (there is deliberately no public admin panel, because that
would be an extra security surface). If you need a password-protected admin
page for the demo, it can be added separately.

## 8. Configuring PHPMailer (forgot-password email)

`forgot.php` calls `send_verification_email()` in **`includes/mailer.php`**,
which sends over Gmail SMTP with **PHPMailer** (Composer). `vendor/` and
`composer.json` / `composer.lock` are already included, so no `php.ini`
sendmail configuration is needed. If `vendor/` is missing, run
`composer install` inside `project/`.

### 1. Create the Gmail App Password

1. Turn on **2-Step Verification** for the Gmail account.
2. Open **Google Account → Security → App passwords**, create one for
   "Mail", and copy the 16-character password. A normal Gmail password will not
   work.

### 2. Create the local SMTP settings

Copy `includes/mail_config.example.php` to
**`includes/mail_config.local.php`** and fill it in:

```php
<?php
return [
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'secure' => 'tls',                        // 'tls' (587) or 'ssl' (465)
    'username' => 'your.address@gmail.com',
    'password' => 'your16charapppassword',
    'from' => 'your.address@gmail.com',        // must match the Gmail account
    'from_name' => 'HKCT SSO',
];
```

Spaces in the App Password are fine (the mailer removes them). The `From:`
address must be the same Gmail account; Gmail rejects other senders.

`mail_config.local.php` contains a secret and is already listed in
`.gitignore`. Never commit or submit it, and regenerate the App Password if it
has been shared.

### 3. Optional: environment variables

Instead of the local file, the SMTP settings can come from environment
variables (useful on a server):

```
HKCT_SMTP_USER, HKCT_SMTP_PASS, HKCT_SMTP_HOST, HKCT_SMTP_PORT,
HKCT_SMTP_SECURE, HKCT_SMTP_FROM, HKCT_SMTP_FROM_NAME
```

### 4. Test and troubleshoot

Request a reset from `forgot.php` for an account whose email is a real mailbox
(for example a `gmail.com` address) and check the inbox and spam folder.

> The built-in demo address `yuwinghim@student.hkct.edu.hk` is fictional: Gmail
> may accept the message, but no one can receive it there. To see a real email,
> register a new account with your own Gmail address, or change the demo user's
> email in `data/users.xml`. The demo build also prints the code on screen
> (`SHOW_VERIFY_CODE_IN_DEMO = true`) so the reset flow works with the fictional
> address.

If sending fails, `includes/mailer.php` logs the technical reason to the PHP
error log (`C:\xampp\apache\logs\error.log` or
`C:\xampp\php\logs\php_error_log`) and `forgot.php` shows both a warning and
the on-screen code so the demo can continue. Common causes: wrong App Password,
2-Step Verification not enabled, Gmail account blocked, port 587 blocked by the
network, or a `From:` address that differs from the authenticated account.

`SHOW_VERIFY_CODE_IN_DEMO` in `includes/config.php` is `true` for the demo, so the
code is always visible. Set it to `false` for a production-style submission
where the code must only come from the email.

### 5. Fallback without Composer

If `vendor/autoload.php` or the local SMTP config is missing, `mailer.php`
falls back to PHP `mail()`. That requires a configured sendmail/SMTP transport
in `php.ini`; this is only a fallback, the normal path is PHPMailer.

## 9. Framework / libraries

The layout is built with a small hand-written CSS framework (`css/style.css`
plus one stylesheet per area), because the reference is a Microsoft 365 /
Blackboard interface rather than a Bootstrap theme. No third-party CSS or
JavaScript libraries are used, and all images and icons are stored locally.

**PHPMailer** (installed with Composer under `vendor/`) is the only external PHP
library. It is used solely to send the forgot-password email over Gmail SMTP;
all page, XML and validation logic is our own code. The selected project brief
permits this mail transport.

## 10. Before submission

* Replace the `TBC` group number / student IDs in every file header and in this
  README.
* Add `group_contribution_form.pdf` (required by the brief).
* Confirm the demo accounts and remove any local test data from `data/*.xml`.
* **Do not submit `includes/mail_config.local.php`**: it holds a real Gmail
  address and App Password. Delete it from the submission/ZIP (or keep it only
  on the demo machine), leave `mail_config.example.php` in place, and regenerate
  the App Password if it has been shared. If you build a ZIP instead of using
  Git, check that the file is not inside it — `.gitignore` only protects Git
  commits.
* Keep `vendor/`, `composer.json` and `composer.lock` so PHPMailer works on the
  school computer without running Composer.
