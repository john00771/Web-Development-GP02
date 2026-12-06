<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : activities.php
 * Purpose    : Blackboard activity schedule (the "Item Page"). The list is read
 *              from data/activities.xml and can be filtered by status or course.
 *              Every item opens the item-detail page homework.php?id=...
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

// Whitelist the filter so a crafted value cannot reach the XML loop.
$allowedFilters = ['all', 'overdue'];
foreach (get_schedule_courses() as $courseId => $course) {
    $allowedFilters[] = 'course:' . $courseId;
}
$filter = $_GET['filter'] ?? 'all';
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

$items = get_activities($filter);
$scheduleCourses = get_schedule_courses();

$bbTitle = '活動排程';
$bbActive = 'activities';
include __DIR__ . '/includes/bb_header.php';
?>
    <div class="bb-content">
      <form class="act-filter" method="get" action="activities.php">
        <label for="filter">篩選</label>
        <select class="bb-select" id="filter" name="filter" data-auto-submit>
          <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>全部顯示</option>
          <option value="overdue" <?= $filter === 'overdue' ? 'selected' : '' ?>>逾期</option>
          <?php foreach ($scheduleCourses as $courseId => $course): ?>
            <option value="course:<?= e($courseId) ?>" <?= $filter === 'course:' . $courseId ? 'selected' : '' ?>>
              <?= e($course['code']) ?> <?= e($course['title']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>

      <section class="act-timeline" id="schedule" aria-label="重要活動">
        <h2 class="act-important">重要</h2>

        <?php if (!$items): ?>
          <p class="act-empty">沒有符合篩選條件的活動。</p>
        <?php endif; ?>

        <?php foreach ($items as $item): ?>
          <?php
            $isOverdue = activity_is_overdue($item);
            $itemId = (string)$item['id'];
          ?>
          <article class="act-item" data-item-id="<?= e($itemId) ?>">
            <div class="act-date"><?= e((string)$item->date_label) ?></div>

            <div class="act-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                <path d="M7 3.5h7l4 4v13H7z"></path>
                <path d="M14 3.5v4h4M9.5 12h5M9.5 15h5M9.5 18h3"></path>
              </svg>
            </div>

            <div class="act-info">
              <a class="act-course" href="homework.php?id=<?= e($itemId) ?>">
                <?= e((string)$item->course_code) ?> - <?= e((string)$item->course_title) ?>
              </a>
              <p class="act-status <?= $isOverdue ? '' : 'is-open' ?>">
                <?= $isOverdue ? '逾期' : '即將到期' ?>: <?= e((string)$item->title) ?>
              </p>
              <p class="act-due">截止日期: <?= e((string)$item->due_display) ?></p>
            </div>

            <button class="act-remove" type="button" data-remove-item aria-label="移除 <?= e((string)$item->title) ?>">移除</button>
          </article>
        <?php endforeach; ?>
      </section>
    </div>
<?php include __DIR__ . '/includes/bb_footer.php'; ?>
