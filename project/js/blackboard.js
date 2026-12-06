/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : js/blackboard.js
 * Purpose    : Blackboard page interactions: mobile navigation, auto-submit
 *              filters, sample-only actions (remove item / continue attempt),
 *              course stars, module-folder accordions and content search.
 */
(function () {
  'use strict';

  var toastTimer = null;

  /** Show the shared Blackboard toast message. */
  function toast(message) {
    var el = document.getElementById('bbToast');
    if (!el) { return; }
    el.textContent = message;
    el.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { el.classList.remove('show'); }, 3000);
  }

  /* ---------- Off-canvas navigation on tablet / mobile ---------- */
  var body = document.body;
  var menuBtn = document.getElementById('bbMenuBtn');
  var overlay = document.getElementById('bbOverlay');

  function setNav(open) {
    body.classList.toggle('nav-open', open);
    if (overlay) { overlay.hidden = !open; }
    if (menuBtn) { menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
  }

  if (menuBtn) {
    menuBtn.addEventListener('click', function () {
      setNav(!body.classList.contains('nav-open'));
    });
  }
  if (overlay) {
    overlay.addEventListener('click', function () { setNav(false); });
  }
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') { setNav(false); }
  });


  /* ---------- Filters submit as soon as they change ---------- */
  document.querySelectorAll('[data-auto-submit]').forEach(function (select) {
    select.addEventListener('change', function () {
      if (select.form) { select.form.submit(); }
    });
  });

  /* ---------- "移除" only hides the row in this demo ---------- */
  document.querySelectorAll('[data-remove-item]').forEach(function (button) {
    button.addEventListener('click', function () {
      var row = button.closest('.act-item');
      if (!row) { return; }
      row.style.transition = 'opacity .2s ease';
      row.style.opacity = '0';
      setTimeout(function () { row.remove(); }, 200);
      toast('已從清單移除（示範操作，不會修改 XML 資料）。');
    });
  });

  /* ---------- Favourite course star ---------- */
  document.querySelectorAll('[data-star]').forEach(function (button) {
    button.addEventListener('click', function () {
      button.classList.toggle('is-on');
      var on = button.classList.contains('is-on');
      button.setAttribute('aria-pressed', on ? 'true' : 'false');
      toast(on ? '已加入我的最愛（示範）。' : '已從我的最愛移除。');
    });
  });

  /* ---------- Course view switch (grid is the implemented view) ---------- */
  document.querySelectorAll('.view-toggle button').forEach(function (button) {
    button.addEventListener('click', function () {
      if (button.getAttribute('data-view') === 'grid') {
        document.querySelectorAll('.view-toggle button').forEach(function (b) {
          b.classList.toggle('is-active', b === button);
        });
      } else {
        toast('清單檢視未包含在本示範中，已保留格狀檢視。');
      }
    });
  });

  /* ---------- Module folder accordion ---------- */
  document.querySelectorAll('[data-folder-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var card = button.closest('.content-card');
      if (!card) { return; }
      var open = card.classList.toggle('open');
      button.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  /* ---------- Content search box ---------- */
  var searchBtn = document.getElementById('contentSearchBtn');
  var searchInput = document.getElementById('contentSearch');
  if (searchBtn && searchInput) {
    searchBtn.addEventListener('click', function () {
      var visible = searchInput.style.display !== 'none';
      searchInput.style.display = visible ? 'none' : 'inline-block';
      if (!visible) { searchInput.focus(); }
    });
    searchInput.addEventListener('input', function () {
      var query = searchInput.value.trim().toLowerCase();
      document.querySelectorAll('#contentList .content-card').forEach(function (card) {
        var title = card.getAttribute('data-content-title') || '';
        card.style.display = title.indexOf(query) === -1 ? 'none' : '';
      });
    });
  }

  /* ---------- Sample-only buttons and tabs ---------- */
  var continueBtn = document.getElementById('continueAttempt');
  if (continueBtn) {
    continueBtn.addEventListener('click', function () {
      toast('此為示範網站，未連接 Blackboard 評分系統。');
    });
  }

  document.querySelectorAll('.js-soon').forEach(function (link) {
    link.addEventListener('click', function (event) {
      event.preventDefault();
      var name = link.getAttribute('data-soon') || '此功能';
      toast('「' + name + '」未包含在本示範中。');
    });
  });
})();