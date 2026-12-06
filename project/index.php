<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : index.php
 * Purpose    : Home page - the CT Single Sign-On Portal. "My Apps" is rendered
 *              dynamically from data/apps.xml, and the FAQ / Contact pages are
 *              integrated as sections at the bottom of the portal.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/contact_handler.php';

$search = trim($_GET['q'] ?? '');
$apps = get_apps($search);

$pageTitle = 'My Apps';
include __DIR__ . '/includes/sso_header.php';
?>
      <!-- Hero illustration and the My Apps grid -->
      <div class="portal">
        <div class="portal-hero">
          <img src="img/sso-banner.png" alt="HKCT 港專 CT Single Sign-On Portal 插圖" width="583" height="578">
        </div>

        <div class="portal-apps" id="apps">
          <h2>My Apps</h2>

          <?php if ($search !== ''): ?>
            <p style="margin:-4px 0 12px;font-size:13px;color:#605e5c">
              搜尋「<?= e($search) ?>」：<?= count($apps) ?> 個應用程式 ·
              <a href="index.php#apps">清除搜尋</a>
            </p>
          <?php endif; ?>

          <?php if (!$apps): ?>
            <p class="apps-empty">找不到相符的應用程式，請嘗試其他關鍵字。</p>
          <?php else: ?>
            <ul class="apps-grid">
              <?php foreach ($apps as $app): ?>
                <?php $url = (string)$app->url; ?>
                <li>
                  <?php if ($url !== '' && $url !== '#'): ?>
                    <a class="app-tile" href="<?= e($url) ?>">
                      <img src="<?= e((string)$app->icon) ?>" alt="" loading="lazy">
                      <span class="app-name"><?= e((string)$app->name) ?></span>
                    </a>
                  <?php else: ?>
                    <a class="app-tile js-external" href="#" data-app="<?= e((string)$app->name) ?>">
                      <img src="<?= e((string)$app->icon) ?>" alt="" loading="lazy">
                      <span class="app-name"><?= e((string)$app->name) ?></span>
                    </a>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>

      <!-- FAQ is integrated in the portal and also available as faq.php -->
      <?php $faqEmbedded = true; include __DIR__ . '/includes/faq_section.php'; ?>

      <!-- Contact is integrated in the portal and also available as contact.php -->
      <?php include __DIR__ . '/includes/contact_section.php'; ?>
<?php include __DIR__ . '/includes/sso_footer.php'; ?>
