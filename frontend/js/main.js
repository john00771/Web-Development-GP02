/*
 * Group      : Group 2
 * Members    : HO CHUN HIN, KHAN MUHAMMAD MUSTAFA, NG KING YAN, YU WING HIM
 * Student IDs: 25530248
 * Date       : 11 December 2026
 * Assignment : Final Project Part I - HKCT Single Sign-On Portal (static HTML)
 * File       : js/main.js
 * Purpose    : Shared front-end behaviour of the SSO pages: the demo toast,
 *              the "My Apps" search filter and the contact form validation.
 *              Everything here is presentation only - no data is submitted,
 *              because Part I is a static front-end assignment.
 */

(function () {
  'use strict';

  /* ---------------------------------------------------------------------
     Demo toast (Bootstrap toast)
     --------------------------------------------------------------------- */

  var toastHost = null;

  /**
   * Show a short message in the bottom-right corner.
   * Bootstrap's toast component handles the animation and auto-hide.
   * @param {string} message Text to display.
   */
  function showToast(message) {
    /* Guard: the page still works if the Bootstrap CDN is unavailable. */
    if (typeof bootstrap === 'undefined' || typeof bootstrap.Toast === 'undefined') {
      return;
    }

    if (!toastHost) {
      toastHost = document.createElement('div');
      toastHost.className = 'toast-container position-fixed bottom-0 end-0 p-3';
      toastHost.style.zIndex = '1090';
      document.body.appendChild(toastHost);
    }

    var toastEl = document.createElement('div');
    toastEl.className = 'toast align-items-center border-0';
    toastEl.setAttribute('role', 'status');
    toastEl.setAttribute('aria-live', 'polite');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.innerHTML =
      '<div class="d-flex">' +
      '<div class="toast-body"></div>' +
      '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="關閉"></button>' +
      '</div>';

    toastEl.querySelector('.toast-body').textContent = message;
    toastHost.appendChild(toastEl);

    var toast = new bootstrap.Toast(toastEl, { delay: 3200 });
    toast.show();

    /* Remove the element once Bootstrap has hidden it. */
    toastEl.addEventListener('hidden.bs.toast', function () {
      toastEl.remove();
    });
  }

  /* Expose the helper so auth.js and blackboard.js can reuse it. */
  window.showToast = showToast;

  /* ---------------------------------------------------------------------
     "My Apps" search filter
     --------------------------------------------------------------------- */

  var appSearch = document.getElementById('appSearch');
  var appsGrid = document.getElementById('appsGrid');
  var appsEmpty = document.getElementById('appsEmpty');

  /* Filter the application tiles while the student types in the search box. */
  if (appSearch && appsGrid) {
    appSearch.addEventListener('input', function () {
      var term = appSearch.value.trim().toLowerCase();
      var visible = 0;

      appsGrid.querySelectorAll('.app-tile').forEach(function (tile) {
        var name = (tile.getAttribute('data-app') || tile.textContent).toLowerCase();
        var match = name.indexOf(term) !== -1;
        tile.parentElement.hidden = !match;
        if (match) { visible += 1; }
      });

      if (appsEmpty) {
        appsEmpty.hidden = visible !== 0;
      }
    });
  }

  /* ---------------------------------------------------------------------
     Application tiles that are not part of this demo
     --------------------------------------------------------------------- */

  document.querySelectorAll('.js-external').forEach(function (link) {
    link.addEventListener('click', function (event) {
      event.preventDefault();
      var name = link.getAttribute('data-app') || '此應用程式';
      showToast('「' + name + '」是外部系統，未包含在這次前端示範中。');
    });
  });

  /* ---------------------------------------------------------------------
     Contact form (front-end validation only)
     --------------------------------------------------------------------- */

  var contactForm = document.getElementById('contactForm');

  if (contactForm) {
    contactForm.addEventListener('submit', function (event) {
      event.preventDefault();

      var valid = true;
      var firstInvalid = null;

      /* Mark one field as invalid and print the message under it. */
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

      /* Remove the error of one field once it becomes valid. */
      function clear(input) {
        var field = input.closest('.form-field');
        var error = field.querySelector('.field-error[data-js-error]');
        if (error) { error.remove(); }
        input.removeAttribute('aria-invalid');
      }

      var name = contactForm.querySelector('#c-name');
      var email = contactForm.querySelector('#c-email');
      var message = contactForm.querySelector('#c-message');

      if (name.value.trim().length < 2) {
        fail(name, '請輸入至少 2 個字元的姓名。');
      } else {
        clear(name);
      }

      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value.trim())) {
        fail(email, '請輸入有效的電郵地址。');
      } else {
        clear(email);
      }

      if (message.value.trim().length < 10) {
        fail(message, '請輸入至少 10 個字元的訊息。');
      } else {
        clear(message);
      }

      if (!valid) {
        firstFocus(firstInvalid);
        return;
      }

      /* Static demo: show a success alert instead of posting to a server. */
      var success = contactForm.querySelector('.contact-success');
      if (!success) {
        success = document.createElement('div');
        success.className = 'alert alert-success contact-success';
        success.setAttribute('role', 'status');
        contactForm.prepend(success);
      }
      success.textContent = '已收到你的留言（示範模式，資料不會送出）。';
      contactForm.reset();
      showToast('聯絡表格已送出（示範模式）。');
    });
  }

  /* Focus helper that tolerates old browsers without scrollIntoView options. */
  function firstFocus(element) {
    if (!element) { return; }
    element.focus();
    if (typeof element.scrollIntoView === 'function') {
      element.scrollIntoView({ block: 'center', behavior: 'smooth' });
    }
  }

  /* ---------------------------------------------------------------------
     Footer year
     --------------------------------------------------------------------- */

  /* Keep the copyright year current without editing ten HTML files a year. */
  document.querySelectorAll('[data-current-year]').forEach(function (node) {
    node.textContent = new Date().getFullYear();
  });
})();
