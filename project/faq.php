<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : faq.php
 * Purpose    : Full FAQ page. It reuses the SSO shell and the same XML-driven
 *              accordion that is integrated in index.php.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = '常見問題 FAQ';
include __DIR__ . '/includes/sso_header.php';
?>
      <div class="portal-section" style="padding-bottom:0">
        <a class="see-all" href="index.php">← 返回我的應用程式</a>
      </div>

      <?php $faqEmbedded = false; include __DIR__ . '/includes/faq_section.php'; ?>

      <section class="portal-section" style="padding-top:0">
        <div class="contact-panel" style="display:block">
          <h3 style="font-size:15px;margin-bottom:8px">還有其他問題？</h3>
          <p style="font-size:13px;color:#424242;margin-bottom:12px">
            資訊科技服務中心會於兩個工作日內回覆你的查詢。
          </p>
          <a class="btn btn-primary" href="contact.php">聯絡我們</a>
        </div>
      </section>
<?php include __DIR__ . '/includes/sso_footer.php'; ?>
