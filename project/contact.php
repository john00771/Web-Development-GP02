<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : contact.php
 * Purpose    : Full contact page. It uses the same form + handler as the
 *              contact section integrated in the SSO portal; submissions are
 *              written to data/messages.xml.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

// Tell the shared handler that this page is the contact page, so it redirects
// back here after a successful submission.
$contactSource = 'contact';
require_once __DIR__ . '/includes/contact_handler.php';

$pageTitle = '聯絡我們 Contact';
include __DIR__ . '/includes/sso_header.php';
?>
      <div class="portal-section" style="padding-bottom:0">
        <a class="see-all" href="index.php">← 返回我的應用程式</a>
      </div>

      <?php include __DIR__ . '/includes/contact_section.php'; ?>
<?php include __DIR__ . '/includes/sso_footer.php'; ?>
