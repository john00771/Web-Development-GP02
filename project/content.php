<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : content.php
 * Purpose    : Blackboard course-content page. Module items are read from
 *              data/content.xml; assignment rows link to the item-detail page
 *              homework.php?id=..., which completes the demo flow.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$courseId = (string)($_GET['course'] ?? '1');
$course = get_course($courseId);
if ($course === null) {
    http_response_code(404);
    $pageTitle = '找不到課程';
    $bbTitle = '課程';
    $bbActive = 'courses';
    include __DIR__ . '/includes/bb_header.php';
    echo '<div class="bb-content"><p class="courses-empty">找不到此課程。<a href="courses.php">返回課程列表</a></p></div>';
    include __DIR__ . '/includes/bb_footer.php';
    exit;
}

$courseId = (string)$course['id'];
$items = get_course_content($courseId);
$instructors = [];
foreach ($course->instructors->instructor ?? [] as $name) {
    $instructors[] = (string)$name;
}

$pageTitle = (string)$course->code . ' - ' . (string)$course->title;
$activeTab = 'content';
$crumb = '';
include __DIR__ . '/includes/course_header.php';
?>
  <!-- Course banner with the course title -->
  <section class="course-hero" style="background-image:url('<?= e((string)$course->banner) ?>')">
    <h1><?= e((string)$course->code) ?> - <?= e((string)$course->title) ?></h1>
  </section>

  <div class="course-wrap">
    <div class="course-main">
      <div class="content-head">
        <h2>課程內容</h2>
        <div style="display:flex;align-items:center;gap:8px">
          <input class="input" id="contentSearch" type="search" placeholder="搜尋課程內容" aria-label="搜尋課程內容"
                 style="display:none;height:34px;width:220px;border:1px solid #8f8f8f">
          <button class="icon-button" type="button" id="contentSearchBtn" aria-label="搜尋課程內容">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
          </button>
        </div>
      </div>

      <div class="content-list" id="contentList">
        <?php if (!$items): ?>
          <p class="courses-empty">此課程暫無內容。</p>
        <?php endif; ?>

        <?php foreach ($items as $item): ?>
          <?php
            $type = (string)$item['type'];
            $title = (string)$item['title'];
            $assignmentId = (string)$item['assignment_id'];
          ?>
          <?php if ($type === 'folder'): ?>
            <div class="content-card" data-content-title="<?= e(mb_strtolower($title)) ?>">
              <button class="content-row" type="button" data-folder-toggle aria-expanded="false">
                <svg class="content-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                  <path d="M3.5 6.5h6l2 2h9v10h-17z"></path>
                </svg>
                <span class="content-text">
                  <span class="content-title"><?= e($title) ?></span>
                  <span class="content-subtitle"><?= e((string)$item->subtitle) ?></span>
                </span>
                <svg class="content-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
              </button>
              <ul class="folder-children">
                <?php foreach ($item->child as $child): ?>
                  <li><?= e((string)$child) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>

          <?php elseif ($type === 'assignment' && $assignmentId !== ''): ?>
            <div class="content-card" data-content-title="<?= e(mb_strtolower($title)) ?>">
              <a class="content-row" href="homework.php?id=<?= e($assignmentId) ?>">
                <svg class="content-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                  <path d="M7 3.5h7l4 4v13H7z"></path><path d="M14 3.5v4h4M9.5 12h5M9.5 15h5M9.5 18h3"></path>
                </svg>
                <span class="content-text">
                  <span class="content-title"><?= e($title) ?></span>
                  <span class="content-due">截止日期: <?= e((string)$item->due) ?></span>
                  <span class="content-group">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="9" cy="8.5" r="3"></circle><path d="M3.5 19a5.5 5.5 0 0 1 11 0"></path><circle cx="17" cy="9.5" r="2.3"></circle><path d="M15.5 14.4A4.5 4.5 0 0 1 20.5 19"></path></svg>
                    <?= e((string)$item->group) ?>
                  </span>
                </span>
              </a>
            </div>

          <?php else: ?>
            <div class="content-card" data-content-title="<?= e(mb_strtolower($title)) ?>">
              <div class="content-row">
                <svg class="content-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                  <path d="M7 3.5h7l4 4v13H7z"></path><path d="M14 3.5v4h4M9.5 12h5M9.5 15h5M9.5 18h3"></path>
                </svg>
                <span class="content-text">
                  <span class="content-title"><?= e($title) ?></span>
                  <span class="content-due">截止日期: <?= e((string)$item->due) ?></span>
                </span>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Staff + actions rail -->
    <aside class="course-rail">
      <section class="rail-card">
        <h2>課程教職員</h2>
        <?php foreach ($instructors as $name): ?>
          <div class="instructor-row">
            <span class="avatar-circle" aria-hidden="true"><?= e(initials($name)) ?></span>
            <span>
              <span class="instructor-name"><?= e($name) ?></span>
              <span class="instructor-role">講師</span>
            </span>
            <a class="mail-btn" href="mailto:ithelp@hkct.edu.hk" aria-label="電郵 <?= e($name) ?>">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5"></rect><path d="m4 6.5 8 6 8-6"></path></svg>
            </a>
          </div>
        <?php endforeach; ?>
        <a class="rail-more" href="contact.php">顯示更多資訊</a>
      </section>

      <section class="rail-card">
        <h2>詳細資料與動作</h2>
        <div class="rail-links">
          <a class="rail-link" href="courses.php">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="7" r="3"></circle><path d="M5 20a7 7 0 0 1 14 0"></path></svg>
            <span><strong>名冊</strong><small>檢視課程中的每一個人</small></span>
          </a>
          <a class="rail-link js-soon" href="#" data-soon="Class Collaborate">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="6" width="13" height="12" rx="1.5"></rect><path d="m16 10 5-3v10l-5-3"></path></svg>
            <span><strong>Class Collaborate</strong><small>加入會議</small></span>
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
          </a>
          <a class="rail-link js-soon" href="#" data-soon="書籍和工具">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H10a2 2 0 0 1 2 2v13a2 2 0 0 0-2-2H4V5.5z"></path><path d="M20 5.5A1.5 1.5 0 0 0 18.5 4H14a2 2 0 0 0-2 2v13a2 2 0 0 1 2-2h6V5.5z"></path></svg>
            <span><strong>書籍和工具</strong><small>檢視課程和教育機構工具</small></span>
          </a>
        </div>
      </section>
    </aside>
  </div>
<?php include __DIR__ . '/includes/course_footer.php'; ?>
