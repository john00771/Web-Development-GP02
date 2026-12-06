<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/sso_header.php
 * Purpose    : Microsoft 365 top bar, HKCT page header and white page canvas
 *              shared by the SSO portal, FAQ and Contact pages.
 */
require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? 'CT Single Sign-On Portal';
$user = current_user();
$userName = $user['name'] ?? '訪客';
$initials = $user ? initials($userName) : '?';
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="HKCT 港專 CT Single Sign-On Portal - 一站式登入平台">
  <title><?= e($pageTitle) ?> - CT Single Sign-On Portal</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/sso.css">
</head>
<body class="sso-body">
  <!-- Microsoft 365 style navigation bar -->
  <header class="o365-bar">
    <button class="waffle-btn" type="button" aria-label="應用程式清單">
      <span class="waffle" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
    </button>

    <form class="o365-search" action="index.php" method="get" role="search">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path>
      </svg>
      <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search this site" aria-label="Search this site">
    </form>

    <div class="o365-right">
      <button class="o365-icon-btn" type="button" aria-label="設定" title="設定">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
          <circle cx="12" cy="12" r="3"></circle>
          <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"></path>
        </svg>
      </button>
      <a class="o365-icon-btn" href="faq.php" aria-label="說明" title="說明">
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <circle cx="12" cy="12" r="9"></circle>
          <path d="M9.6 9.2a2.5 2.5 0 1 1 3.4 2.3c-.6.3-1 .9-1 1.6v.4"></path>
          <path d="M12 17h.01"></path>
        </svg>
      </a>
      <details class="o365-account">
        <summary class="o365-avatar" title="<?= e($userName) ?>" aria-label="帳戶選單"><?= e($initials) ?></summary>
        <div class="account-menu">
          <div class="account-name">
            <?= e($userName) ?>
            <span><?= e($user['email'] ?? '') ?></span>
          </div>
          <a href="index.php">我的應用程式</a>
          <a href="faq.php">常見問題</a>
          <a href="contact.php">聯絡我們</a>
          <a class="account-logout" href="logout.php">登出</a>
        </div>
      </details>
    </div>
  </header>

  <!-- HKCT product header -->
  <div class="site-head">
    <a class="site-brand" href="index.php">
      <img src="img/hkct-logo.png" alt="HKCT 港專">
      <span>CT Single Sign-On Portal</span>
    </a>
  </div>

  <!-- White canvas that holds the page content -->
  <main class="site-canvas">
    <div class="canvas-toolbar">
      <button type="button" aria-label="共用">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
          <circle cx="18" cy="5" r="2.5"></circle><circle cx="6" cy="12" r="2.5"></circle><circle cx="18" cy="19" r="2.5"></circle>
          <path d="m8.3 10.8 7.4-4.3M8.3 13.2l7.4 4.3"></path>
        </svg>
        Share
      </button>
      <button type="button" aria-label="更多選項">&hellip;</button>
    </div>
