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
