<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : homework.php
 * Purpose    : Item-detail page. One assignment is read from data/activities.xml
 *              by its id and shown with its due date, group members, grade and
 *              remaining attempts (Blackboard assignment view).
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$itemId = trim((string)($_GET['id'] ?? ''));

// No id at all means this page was opened directly or reached from an old
// bookmark; send the visitor to the activity list instead of showing an
// empty "not found (id: )" page.
if ($itemId === '') {
    header('Location: activities.php');
    exit;
}

$item = get_activity($itemId);

if ($item === null) {
    http_response_code(404);
    $pageTitle = '找不到活動';
    $bbTitle = '活動';
    $bbActive = 'activities';
    include __DIR__ . '/includes/bb_header.php';
    echo '<div class="bb-content"><p class="act-empty">找不到此活動（id: ' . e($itemId) . '）。<a href="activities.php">返回活動排程</a></p></div>';
    include __DIR__ . '/includes/bb_footer.php';
    exit;
}

$course = get_course((string)$item['course_id']) ?? get_course(1);
$title = (string)$item->title;
$members = [];
foreach ($item->members->member ?? [] as $member) {
    $members[] = (string)$member;
}

$pageTitle = $title;
$crumb = $title;
$showTabs = false;
include __DIR__ . '/includes/course_header.php';
?>
  <div class="hw-page">
    <h1 class="hw-title"><?= e($title) ?></h1>

    <div class="hw-wrap">
      <div class="hw-main">
        <h2 class="hw-section-title">詳細資料</h2>
      <div class="hw-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
          <rect x="3.5" y="5" width="17" height="15" rx="1.5"></rect><path d="M3.5 9.5h17M8 3v4M16 3v4"></path>
        </svg>
        <span>評估截止日期: <?= e((string)$item->due_display) ?></span>
      </div>

      <h2 class="hw-section-title">測驗詳細資料</h2>
      <p class="hw-meta">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
          <circle cx="9" cy="8.5" r="3"></circle><path d="M3.5 19a5.5 5.5 0 0 1 11 0"></path>
          <circle cx="17" cy="9.5" r="2.3"></circle><path d="M15.5 14.4A4.5 4.5 0 0 1 20.5 19"></path>
        </svg>
        小組作業
      </p>
      <p class="hw-meta">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
          <circle cx="9" cy="8.5" r="3"></circle><path d="M3.5 19a5.5 5.5 0 0 1 11 0"></path>
          <circle cx="17" cy="9.5" r="2.3"></circle><path d="M15.5 14.4A4.5 4.5 0 0 1 20.5 19"></path>
        </svg>
        <a href="#" class="js-soon" data-soon="小組"><?= e((string)$item->group) ?></a>
      </p>

      <?php if ($members): ?>
        <h2 class="members-title">小組成員（<?= count($members) ?> 人）</h2>
        <?php foreach ($members as $member): ?>
          <div class="member-row">
            <span class="avatar-circle" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="26" height="26" fill="#9a9a9a" aria-hidden="true">
                <circle cx="12" cy="9" r="3.6"></circle>
                <path d="M4.8 20c0-3.5 3.2-5.6 7.2-5.6s7.2 2.1 7.2 5.6z"></path>
              </svg>
            </span>
            <span><?= e($member) ?></span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <aside class="hw-rail">
      <section class="grade-card">
        <h2>成績/試</h2>

        <div class="grade-row">
          <span class="label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
              <rect x="4" y="4" width="16" height="16" rx="2"></rect><path d="M8 14v3M12 10v7M16 12v5"></path>
            </svg>
            最高分數
          </span>
          <span class="value"><?= e((string)$item->max_score) ?> 分</span>
        </div>
        <p class="grade-note">草稿儲存於 <?= e((string)$item->draft_saved) ?></p>

        <div class="grade-row">
          <span class="label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
              <path d="M6 4h9l3 3v13H6z"></path><path d="M9 12h6M9 16h4"></path>
            </svg>
            嘗試：剩餘 <?= e((string)$item->attempts_left) ?> 次嘗試
          </span>
        </div>

        <button class="btn btn-dark btn-block" type="button" id="continueAttempt">繼續嘗試</button>
      </section>
    </aside>
    </div>
  </div>
<?php include __DIR__ . '/includes/course_footer.php'; ?>
