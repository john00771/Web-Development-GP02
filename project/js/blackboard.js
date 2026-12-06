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


