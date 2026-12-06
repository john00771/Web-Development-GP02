<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/course_header.php
 * Purpose    : Blackboard course top bar (home, course switcher, breadcrumb)
 *              and the tab bar used by the course-content and assignment pages.
 */
require_once __DIR__ . '/auth.php';
require_login();

$pageTitle = $pageTitle ?? '課程';
$course = $course ?? null;
$activeTab = $activeTab ?? 'content';
$showTabs = $showTabs ?? true;
$crumb = $crumb ?? '';
$pageCss = $pageCss ?? [];
$user = current_user();
$userName = $user['name'] ?? '';
$courseId = $course ? (string)$course['id'] : '1';
$courseCode = $course ? (string)$course->code : '';
$courseTitle = $course ? (string)$course->title : '';
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Blackboard Learn - HKCT 港專課程內容">
  <title><?= e($pageTitle) ?> - Blackboard</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/blackboard.css">
  <link rel="stylesheet" href="css/course.css">
</head>
<body class="bb-body">
  <!-- Blackboard course top bar -->
  <header class="course-topbar">
    <a class="home-btn" href="activities.php" aria-label="Blackboard 首頁" title="Blackboard 首頁">
      <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
        <path d="m4 11 8-7 8 7"></path><path d="M6 9.5V20h12V9.5"></path>
      </svg>
    </a>
    <a class="course-switch" href="courses.php">
      課程
      <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
    </a>
    <nav class="course-breadcrumb" aria-label="麵包屑">
      <a class="crumb" href="content.php?course=<?= e($courseId) ?>"><?= e($courseCode) ?> - <?= e($courseTitle) ?></a>
      <?php if ($crumb !== ''): ?>
        <span aria-hidden="true">›</span>
        <span class="crumb"><?= e($crumb) ?></span>
      <?php endif; ?>
    </nav>
    <span class="spacer"></span>
    <a class="chart-btn" href="courses.php">圖表</a>
    <a class="topbar-logout" href="logout.php">登出</a>
    <span class="avatar-circle" title="<?= e($userName) ?>"><?= e(initials($userName)) ?></span>
  </header>

<?php if ($showTabs): ?>
  <!-- Course tabs; 內容 is the implemented tab. -->
  <nav class="course-tabs" aria-label="課程選單">
    <a href="content.php?course=<?= e($courseId) ?>" class="<?= $activeTab === 'content' ? 'active' : '' ?>">內容</a>
    <a href="#" class="js-soon" data-soon="行事曆">行事曆</a>
    <a href="#" class="js-soon" data-soon="通告">通告 <span class="tab-badge">1</span></a>
    <a href="#" class="js-soon" data-soon="討論">討論</a>
    <a href="#" class="js-soon" data-soon="成績單">成績單</a>
    <a href="#" class="js-soon" data-soon="訊息">訊息</a>
    <a href="#" class="js-soon" data-soon="小組">小組</a>
    <a href="#" class="js-soon" data-soon="成就">成就</a>
  </nav>
<?php endif; ?>
