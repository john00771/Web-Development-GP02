<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : courses.php
 * Purpose    : Blackboard course list. Courses are read from data/courses.xml
 *              and can be searched / filtered by term; the "待辦事宜" rail is
 *              calculated from data/activities.xml.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$search = trim($_GET['q'] ?? '');
$term = trim($_GET['term'] ?? '');
$filter = $_GET['filter'] ?? 'all';
if (!in_array($filter, ['all', 'open', 'instructor'], true)) {
    $filter = 'all';
}
$perPage = (int)($_GET['per'] ?? 25);
if (!in_array($perPage, [25, 50, 100], true)) {
    $perPage = 25;
}

$courses = get_courses($term, $search, $filter);
$total = count($courses);
$courses = array_slice($courses, 0, $perPage);

// Group the visible courses by term, keeping the XML term order.
$terms = get_terms();
$grouped = [];
foreach ($terms as $termName) {
    $grouped[$termName] = [];
}
foreach ($courses as $course) {
    $grouped[(string)$course->term][] = $course;
}

$dueGroups = get_due_groups();

$bbTitle = '課程';
$bbActive = 'courses';
include __DIR__ . '/includes/bb_header.php';
?>
    <div class="courses-layout">
      <div class="courses-main">
        <!-- Search / term / filter toolbar -->
        <form class="courses-toolbar" method="get" action="courses.php#courses">
          <div class="view-toggle" role="group" aria-label="檢視模式">
            <button type="button" data-view="list" aria-label="清單檢視" title="清單檢視">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <button type="button" class="is-active" data-view="grid" aria-label="格狀檢視" title="格狀檢視">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="4" width="7" height="7"></rect><rect x="13" y="4" width="7" height="7"></rect><rect x="4" y="13" width="7" height="7"></rect><rect x="13" y="13" width="7" height="7"></rect></svg>
            </button>
          </div>

          <div class="course-search">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="搜尋您的課程" aria-label="搜尋您的課程">
          </div>

          <div class="bb-field">
            <label for="term">學期</label>
            <select id="term" name="term">
              <option value="">所有學期</option>
              <?php foreach ($terms as $termName): ?>
                <option value="<?= e($termName) ?>" <?= $term === $termName ? 'selected' : '' ?>><?= e($termName) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="bb-field">
            <label for="filter">篩選器</label>
            <select id="filter" name="filter">
              <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>所有課程</option>
              <option value="open" <?= $filter === 'open' ? 'selected' : '' ?>>開放中</option>
              <option value="instructor" <?= $filter === 'instructor' ? 'selected' : '' ?>>有多位講師</option>
            </select>
          </div>

          <div class="per-page">
            <select name="per" aria-label="每頁項目數">
              <?php foreach ([25, 50, 100] as $size): ?>
                <option value="<?= $size ?>" <?= $perPage === $size ? 'selected' : '' ?>><?= $size ?></option>
              <?php endforeach; ?>
            </select>
            <span>每頁項目數</span>
          </div>

          <button class="sr-only" type="submit">套用篩選</button>
        </form>

        <p class="course-count"><?= $total ?> 個結果</p>

        <?php if (!$courses): ?>
          <p class="courses-empty">找不到符合條件的課程。</p>
        <?php endif; ?>

        <div id="courses">
          <?php foreach ($grouped as $termName => $termCourses): ?>
            <?php if (!$termCourses) { continue; } ?>
            <h2 class="course-term"><?= e($termName) ?></h2>
            <div class="course-grid">
              <?php foreach ($termCourses as $course): ?>
                <?php
                  $courseId = (string)$course['id'];
                  $courseUrl = 'content.php?course=' . urlencode($courseId);
                ?>
                <article class="course-card">
                  <a class="course-banner" href="<?= e($courseUrl) ?>" style="background-image:url('<?= e((string)$course->banner) ?>')" aria-label="<?= e((string)$course->title) ?>"></a>
                  <div class="course-body">
                    <div class="course-code"><?= e((string)$course->code) ?></div>
                    <a class="course-name" href="<?= e($courseUrl) ?>"><?= e((string)$course->title) ?></a>
                    <div class="course-open"><?= (string)$course->open === '1' ? '開放' : '未開放' ?></div>
                  </div>
                  <div class="course-footer">
                    <a class="course-teachers" href="<?= e($courseUrl) ?>"><?= e((string)$course->teachers) ?></a>
                    <button class="star-btn" type="button" data-star aria-label="我的最愛" title="我的最愛">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m12 3.8 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z"></path></svg>
                    </button>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- "待辦事宜" rail: computed from the activity due dates -->
      <aside class="due-rail" aria-label="待辦事宜">
        <h2>待辦事宜</h2>

        <details class="due-group" open>
          <summary>過期</summary>
          <div class="due-items">
            <?php if (!$dueGroups['overdue']): ?>
              <p class="due-none">沒有過期的項目</p>
            <?php endif; ?>
            <?php foreach (array_slice($dueGroups['overdue'], 0, 3) as $item): ?>
              <?php [$month, $day] = due_badge((string)$item->due); ?>
              <a class="due-item" href="homework.php?id=<?= e((string)$item['id']) ?>">
                <span class="due-badge"><span><?= e($month) ?></span><strong><?= e($day) ?></strong></span>
                <span class="due-text">
                  <span class="due-title"><?= e((string)$item->title) ?></span>
                  <span class="due-course"><?= e((string)$item->course_code) ?> - <?= e((string)$item->course_title) ?></span>
                  <span class="due-date"><?= e(due_rail_text((string)$item->due)) ?></span>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </details>

        <details class="due-group" open>
          <summary>今天到期</summary>
          <div class="due-items">
            <?php if (!$dueGroups['today']): ?>
              <p class="due-none">沒有今天到期的項目</p>
            <?php endif; ?>
            <?php foreach ($dueGroups['today'] as $item): ?>
              <?php [$month, $day] = due_badge((string)$item->due); ?>
              <a class="due-item" href="homework.php?id=<?= e((string)$item['id']) ?>">
                <span class="due-badge"><span><?= e($month) ?></span><strong><?= e($day) ?></strong></span>
                <span class="due-text">
                  <span class="due-title"><?= e((string)$item->title) ?></span>
                  <span class="due-course"><?= e((string)$item->course_code) ?> - <?= e((string)$item->course_title) ?></span>
                  <span class="due-date"><?= e(due_rail_text((string)$item->due)) ?></span>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </details>

        <details class="due-group" open>
          <summary>即將到期</summary>
          <div class="due-items">
            <?php if (!$dueGroups['soon']): ?>
              <p class="due-none">未來七日沒有到期項目</p>
            <?php endif; ?>
            <?php foreach (array_slice($dueGroups['soon'], 0, 4) as $item): ?>
              <?php [$month, $day] = due_badge((string)$item->due); ?>
              <a class="due-item" href="homework.php?id=<?= e((string)$item['id']) ?>">
                <span class="due-badge"><span><?= e($month) ?></span><strong><?= e($day) ?></strong></span>
                <span class="due-text">
                  <span class="due-title"><?= e((string)$item->title) ?></span>
                  <span class="due-course"><?= e((string)$item->course_code) ?> - <?= e((string)$item->course_title) ?></span>
                  <span class="due-date"><?= e(due_rail_text((string)$item->due)) ?></span>
                </span>
              </a>
            <?php endforeach; ?>
            <a class="due-more" href="activities.php">顯示更多</a>
          </div>
        </details>
      </aside>
    </div>
<?php include __DIR__ . '/includes/bb_footer.php'; ?>
