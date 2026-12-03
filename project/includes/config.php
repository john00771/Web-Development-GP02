<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/config.php
 * Purpose    : Single place for site constants, XML data paths, session
 *              start-up and the demo switches used by every page.
 */

// Start one session for the whole site so the login state can be shared
// between the SSO portal and the Blackboard screens (Part II requirement).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Dynamic pages must never be served from the browser cache: after a logout or
// a code update the user should always see the current page and login state.
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

// All pages show Hong Kong time; the due dates in the XML use this zone.
date_default_timezone_set('Asia/Hong_Kong');

// Absolute paths of the XML "database" files kept in data/.
define('DATA_DIR', __DIR__ . '/../data/');
define('USERS_FILE', DATA_DIR . 'users.xml');
define('APPS_FILE', DATA_DIR . 'apps.xml');
define('COURSES_FILE', DATA_DIR . 'courses.xml');
define('ACTIVITIES_FILE', DATA_DIR . 'activities.xml');
define('CONTENT_FILE', DATA_DIR . 'content.xml');
define('FAQ_FILE', DATA_DIR . 'faq.xml');
define('MESSAGES_FILE', DATA_DIR . 'messages.xml');

// Only these student mail domains are accepted at registration, because the
// forgot-password mail has to reach a real Gmail / school mailbox.
define('ALLOWED_EMAIL_DOMAINS', ['student.hkct.edu.hk', 'student.ctihe.edu.hk', 'gmail.com']);

// Demo build: the verification code is emailed through PHPMailer, but is also
// shown on screen so the flow can be demonstrated with the fictional demo
// address (yuwinghim@student.hkct.edu.hk) or when the network blocks SMTP.
// Set this to false in a real deployment.
define('SHOW_VERIFY_CODE_IN_DEMO', true);

// Sender used by the forgot-password email. With a Gmail SMTP relay the From
// address normally has to be the same Gmail account you authenticate with.
define('MAIL_FROM', 'no-reply@hkct.edu.hk');
define('MAIL_FROM_NAME', 'HKCT SSO');

// Account / display constants reused by the layouts.
define('SITE_NAME', 'CT Single Sign-On Portal');
define('SCHOOL_NAME', 'HKCT');
define('DEMO_EMAIL', 'yuwinghim@student.hkct.edu.hk');
define('DEMO_PASSWORD', 'Hkct@2026');

// Bump this when the session payload changes. Sessions created by an older
// build are treated as signed out, so a stale browser session can never skip
// the login step after the code is updated.
define('SESSION_VERSION', 2);
