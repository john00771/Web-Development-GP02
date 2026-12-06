<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/bb_header.php
 * Purpose    : Blackboard shell (dark navigation rail, page title bar) used by
 *              the activities and courses pages.
 */
require_once __DIR__ . '/auth.php';
require_login();

$bbTitle = $bbTitle ?? '活動排程';
$bbActive = $bbActive ?? '';
$user = current_user();
$userName = $user['name'] ?? '';
$pageCss = $pageCss ?? [];
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Blackboard Learn - HKCT 港專網上學習平台">
  <title><?= e($bbTitle) ?> - Blackboard</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/blackboard.css">
<?php foreach ($pageCss as $cssFile): ?>
  <link rel="stylesheet" href="<?= e($cssFile) ?>">
<?php endforeach; ?>
</head>
<body class="bb-body">
  <!-- Dark navigation rail -->
  <aside class="bb-sidebar" id="bbSidebar">
    <a class="bb-brand" href="index.php" title="返回 SSO 首頁">
      <img src="img/activity_blackboard_logo_white.svg" alt="Blackboard">
    </a>
    <div class="bb-user">
      <span class="avatar-circle" aria-hidden="true"><?= e(initials($userName)) ?></span>
      <span><?= e($userName) ?></span>
    </div>
    <nav class="bb-nav" aria-label="Blackboard 主選單">
      <a href="activities.php" class="<?= $bbActive === 'activities' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M10 8.5v7l6-3.5-6-3.5z"></path></svg>
        <span>活動</span>
      </a>
      <a href="courses.php" class="<?= $bbActive === 'courses' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H10a2 2 0 0 1 2 2v13a2 2 0 0 0-2-2H4V5.5z"></path><path d="M20 5.5A1.5 1.5 0 0 0 18.5 4H14a2 2 0 0 0-2 2v13a2 2 0 0 1 2-2h6V5.5z"></path></svg>
        <span>課程</span>
      </a>
      <a href="activities.php#schedule" title="活動時間表">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15" rx="1.5"></rect><path d="M3.5 9.5h17M8 3v4M16 3v4"></path></svg>
        <span>行事曆</span>
      </a>
      <a href="faq.php" title="訊息與說明">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5"></rect><path d="m4 6.5 8 6 8-6"></path></svg>
        <span>訊息</span>
      </a>
      <a href="courses.php" title="成績">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V10M12 20V4M19 20v-7"></path></svg>
        <span>成績</span>
      </a>
      <a href="contact.php" title="工具與支援">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 6.5a3.5 3.5 0 0 0-4.9 4.9L4 17v3h3l5.6-5.6a3.5 3.5 0 0 0 4.9-4.9l-2.1 2.1-2.4-2.4 2.1-2.1z"></path></svg>
        <span>工具</span>
      </a>
    </nav>
    <div class="bb-nav-bottom">
      <nav class="bb-nav" aria-label="帳戶">
        <a href="logout.php" class="bb-logout">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4H6.5A1.5 1.5 0 0 0 5 5.5v13A1.5 1.5 0 0 0 6.5 20H14"></path><path d="M17 8.5 20.5 12 17 15.5M10 12h10.5"></path></svg>
          <span>登出</span>
        </a>
      </nav>
      <div class="bb-legal">
        <a href="faq.php">私隱權</a><span>·</span>
        <a href="contact.php">條款</a><span>·</span>
        <a href="contact.php">無障礙</a>
      </div>
    </div>
  </aside>

  <!-- Page column -->
  <div class="bb-main">
    <header class="bb-topbar">
      <button class="bb-menu-btn" type="button" id="bbMenuBtn" aria-label="開啟選單" aria-controls="bbSidebar" aria-expanded="false">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
      </button>
      <h1 class="bb-title"><?= e($bbTitle) ?></h1>
      <span class="spacer"></span>
      <button class="bb-icon-btn" type="button" aria-label="設定" title="設定">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
          <circle cx="12" cy="12" r="3"></circle>
          <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"></path>
        </svg>
      </button>
    </header>
