/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : js/sso.js
 * Purpose    : Small interactions of the SSO portal: demo notice for external
 *              apps, front-end validation of the integrated contact form and
 *              keyboard support for the FAQ accordion.
 */
(function () {
  'use strict';

  var toastTimer = null;

  /** Show a one-off message at the bottom of the screen. */
  function toast(message) {
    var el = document.getElementById('portalToast');
    if (!el) {
      el = document.createElement('div');
      el.id = 'portalToast';
      el.className = 'portal-toast';
      el.setAttribute('role', 'status');
      el.setAttribute('aria-live', 'polite');
      document.body.appendChild(el);
    }
    el.textContent = message;
    el.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { el.classList.remove('show'); }, 3200);
  }

  /* External applications are not part of this demo. */
  document.querySelectorAll('.js-external').forEach(function (link) {
    link.addEventListener('click', function (event) {
      event.preventDefault();
      var name = link.getAttribute('data-app') || '此應用程式';
      toast('「' + name + '」未包含在本示範中；請開啟 Blackboard 體驗完整流程。');
    });
  });

  /* Contact form: front-end layer of validation. */
  var contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (event) {
      var valid = true;
      var firstInvalid = null;

      function fail(input, message) {
        var field = input.closest('.form-field');
        var error = field.querySelector('.field-error[data-js-error]');
        if (!error) {
          error = document.createElement('p');
          error.className = 'field-error';
          error.setAttribute('data-js-error', '');
          field.appendChild(error);
        }
        error.textContent = message;
        input.setAttribute('aria-invalid', 'true');
        valid = false;
        if (!firstInvalid) { firstInvalid = input; }
      }

      function clear(input) {
        var field = input.closest('.form-field');
        var error = field.querySelector('.field-error[data-js-error]');
        if (error) { error.remove(); }
        input.removeAttribute('aria-invalid');
      }

      var name = contactForm.querySelector('#c-name');
      var email = contactForm.querySelector('#c-email');
      var message = contactForm.querySelector('#c-message');

      if (name.value.trim() === '') {
        fail(name, '請輸入姓名。');
      } else { clear(name); }

      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value.trim())) {
        fail(email, '請輸入有效的電郵地址。');
      } else { clear(email); }

      if (message.value.trim().length < 10) {
        fail(message, '請輸入至少 10 個字元的訊息。');
      } else { clear(message); }

      if (!valid) {
        event.preventDefault();
        if (firstInvalid) { firstInvalid.focus(); }
      }
    });
  }

  /* Account menu: close it when clicking elsewhere or pressing Escape. */
  var accountMenu = document.querySelector('.o365-account');
  if (accountMenu) {
    document.addEventListener('click', function (event) {
      if (accountMenu.open && !accountMenu.contains(event.target)) {
        accountMenu.open = false;
      }
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') { accountMenu.open = false; }
    });
  }

  /* Allow Enter/Space to toggle FAQ <details> summaries. */
  document.querySelectorAll('.faq-item summary').forEach(function (summary) {
    summary.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        summary.parentElement.open = !summary.parentElement.open;
      }
    });
  });
})();
