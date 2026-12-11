/*
 * Group      : Group 2
 * Members    : HO CHUN HIN, KHAN MUHAMMAD MUSTAFA, NG KING YAN, YU WING HIM
 * Student IDs: 25530248
 * Date       : 11 December 2026
 * Assignment : Final Project Part I - HKCT Single Sign-On Portal (static HTML)
 * File       : js/blackboard.js
 * Purpose    : Front-end behaviour of the Blackboard pages: the off-canvas
 *              navigation rail, the activity filter, the course search, the
 *              folder toggle of the course content and the demo buttons.
 *              All filtering happens in the browser on the static markup.
 */

(function () {
  'use strict';

  /* Reuse the toast helper from main.js when that file is also loaded. */
  function toast(message) {
    if (typeof window.showToast === 'function') {
      window.showToast(message);
    }
  }

  /* ---------------------------------------------------------------------
     Off-canvas navigation rail (small screens)
     --------------------------------------------------------------------- */

  var body = document.body;
  var menuBtn = document.getElementById('bbMenuBtn');
  var overlay = document.getElementById('bbOverlay');
  var sidebar = document.getElementById('bbSidebar');

  /* Open or close the navigation rail on phones and tablets. */
  function setNav(open) {
    body.classList.toggle('nav-open', open);
    if (menuBtn) { menuBtn.setAttribute('aria-expanded', String(open)); }
    if (overlay) { overlay.hidden = !open; }
  }

  if (menuBtn && sidebar) {
    menuBtn.addEventListener('click', function () {
      setNav(!body.classList.contains('nav-open'));
    });
  }

  /* The dim overlay and Escape both close the rail. */
  if (overlay) {
    overlay.addEventListener('click', function () { setNav(false); });
  }
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') { setNav(false); }
  });

  /* ---------------------------------------------------------------------
     Activity timeline filter (activities.html)
     --------------------------------------------------------------------- */

  var activityFilter = document.getElementById('activityFilter');
  var timeline = document.getElementById('schedule');

  if (activityFilter && timeline) {
    var actItems = Array.prototype.slice.call(timeline.querySelectorAll('.act-item'));
    var actEmpty = document.getElementById('actEmpty');

    activityFilter.addEventListener('change', function () {
      var value = activityFilter.value;
      var visible = 0;

      actItems.forEach(function (item) {
        var show = value === 'all' ||
          (value === 'overdue' && item.getAttribute('data-overdue') === 'true') ||
          (value === 'open' && item.getAttribute('data-overdue') !== 'true') ||
          (value.indexOf('course:') === 0 && item.getAttribute('data-course') === value.slice(7));

        item.hidden = !show;
        if (show) { visible += 1; }
      });

      if (actEmpty) { actEmpty.hidden = visible !== 0; }
    });

    /* "移除" hides one row from the list (demo only, nothing is deleted). */
    timeline.querySelectorAll('[data-remove-item]').forEach(function (button) {
      button.addEventListener('click', function () {
        var item = button.closest('.act-item');
        var title = item.querySelector('.act-status').textContent.trim();
        item.hidden = true;
        toast('已從示範清單移除：' + title);
        var remaining = timeline.querySelectorAll('.act-item:not([hidden])').length;
        if (actEmpty) { actEmpty.hidden = remaining !== 0; }
      });
    });
  }

  /* ---------------------------------------------------------------------
     Course list: search, view switch and favourite stars (courses.html)
     --------------------------------------------------------------------- */

  var courseSearch = document.getElementById('courseSearch');
  var courseGrid = document.getElementById('courses');

  if (courseSearch && courseGrid) {
    var courseCards = Array.prototype.slice.call(courseGrid.querySelectorAll('.course-card'));
    var courseCount = document.getElementById('courseCount');
    var coursesEmpty = document.getElementById('coursesEmpty');
    var termBlocks = Array.prototype.slice.call(courseGrid.querySelectorAll('[data-term-block]'));

    courseSearch.addEventListener('input', function () {
      var term = courseSearch.value.trim().toLowerCase();
      var visible = 0;

      courseCards.forEach(function (card) {
        var text = (card.getAttribute('data-search') || card.textContent).toLowerCase();
        var match = text.indexOf(term) !== -1;
        card.closest('.course-col').hidden = !match;
        if (match) { visible += 1; }
      });

      /* Hide a term heading whose courses are all filtered out. */
      termBlocks.forEach(function (block) {
        var hasVisible = block.querySelector('.course-col:not([hidden])') !== null;
        block.hidden = !hasVisible;
      });

      if (courseCount) {
        courseCount.textContent = visible + ' 個結果';
      }
      if (coursesEmpty) {
        coursesEmpty.hidden = visible !== 0;
      }
    });

    /* Grid / list switch only changes the active button in this static demo. */
    document.querySelectorAll('.view-toggle [data-view]').forEach(function (button) {
      button.addEventListener('click', function () {
        document.querySelectorAll('.view-toggle [data-view]').forEach(function (other) {
          other.classList.toggle('is-active', other === button);
        });
        toast(button.getAttribute('data-view') === 'list'
          ? '清單檢視（示範外觀）'
          : '格狀檢視');
      });
    });

    /* Favourite star toggles its own state. */
    courseGrid.querySelectorAll('[data-star]').forEach(function (button) {
      button.addEventListener('click', function () {
        var on = button.classList.toggle('is-on');
        button.setAttribute('aria-pressed', String(on));
        toast(on ? '已加入我的最愛' : '已移除我的最愛');
      });
    });
  }

  /* ---------------------------------------------------------------------
     Course content page: expandable folders
     --------------------------------------------------------------------- */

  document.querySelectorAll('[data-folder-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var card = button.closest('.content-card');
      var open = card.classList.toggle('open');
      button.setAttribute('aria-expanded', String(open));
    });
  });

  /* Content search filters the visible module cards by title. */
  var contentSearch = document.getElementById('contentSearch');
  var contentList = document.getElementById('contentList');

  if (contentSearch && contentList) {
    contentSearch.addEventListener('input', function () {
      var term = contentSearch.value.trim().toLowerCase();
      contentList.querySelectorAll('.content-card').forEach(function (card) {
        var title = (card.getAttribute('data-content-title') || '').toLowerCase();
        card.hidden = term !== '' && title.indexOf(term) === -1;
      });
    });
  }

  /* ---------------------------------------------------------------------
     Demo-only actions
     --------------------------------------------------------------------- */

  /* "繼續嘗試" and other placeholder links simply explain themselves. */
  var continueAttempt = document.getElementById('continueAttempt');
  if (continueAttempt) {
    continueAttempt.addEventListener('click', function () {
      toast('這是前端示範頁，沒有真正的測驗可以開始。');
    });
  }

  /* Links marked .js-soon are features outside the scope of Part I. */
  document.querySelectorAll('.js-soon').forEach(function (link) {
    link.addEventListener('click', function (event) {
      event.preventDefault();
      toast('「' + (link.getAttribute('data-soon') || '此功能') + '」未包含在這次前端示範中。');
    });
  });
})();
