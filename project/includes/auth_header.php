<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/auth_header.php
 * Purpose    : Shared <head>, split-screen photo and white panel used by the
 *              login, register and forgot-password pages.
 */
$pageTitle = $pageTitle ?? '登入';
$authWide = $authWide ?? false;
$logoHref = $logoHref ?? 'login.php';
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="HKCT 港專 CT Single Sign-On Portal - 登入及帳戶管理">
  <title><?= e($pageTitle) ?> | HKCT SSO</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/auth.css">
</head>
<body class="auth-page">
  <!-- Left: campus photograph reproduced from the reference sign-in page. -->
  <div class="auth-visual" role="img" aria-label="HKCT 港專校園"></div>

  <!-- Right: the sign-in panel. -->
  <main class="auth-panel <?= $authWide ? 'auth-panel--wide' : '' ?>">
    <a href="<?= e($logoHref) ?>" aria-label="HKCT 港專">
      <img class="auth-logo" src="img/hkct-logo.png" alt="HKCT 港專">
    </a>
