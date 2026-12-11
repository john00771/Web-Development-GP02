/*
 * Group      : Group 2
 * Members    : HO CHUN HIN, KHAN MUHAMMAD MUSTAFA, NG KING YAN, YU WING HIM
 * Student IDs: 25530248
 * Date       : 11 December 2026
 * Assignment : Final Project Part I - HKCT Single Sign-On Portal (static HTML)
 * File       : js/auth.js
 * Purpose    : Front-end behaviour of the three account pages. The sign-in,
 *              registration and password-reset forms are validated here and the
 *              multi-step screens are switched with JavaScript; there is no
 *              server, so a valid form simply moves to the next static page.
 */

(function () {
  'use strict';

  /* ---------------------------------------------------------------------
     Small helpers
     --------------------------------------------------------------------- */

  /**
   * Print an error message under a field.
   * @param {HTMLElement} input Field that failed validation.
   * @param {string} message Message shown in red under the field.
   */
  function showError(input, message) {
    var field = input.closest('.form-field') || input.parentElement;
    var error = field.querySelector('.field-error[data-js-error]');
    if (!error) {
      error = document.createElement('p');
      error.className = 'field-error';
      error.setAttribute('data-js-error', '');
      field.appendChild(error);
    }
    error.textContent = message;
    input.setAttribute('aria-invalid', 'true');
    input.classList.add('is-invalid');
  }

  /** Remove the error message of a field. */
  function clearError(input) {
    var field = input.closest('.form-field') || input.parentElement;
    var error = field.querySelector('.field-error[data-js-error]');
    if (error) { error.remove(); }
    input.removeAttribute('aria-invalid');
    input.classList.remove('is-invalid');
  }

  /** Return true when the string looks like an email address. */
  function isEmail(value) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value.trim());
  }

  /** Password policy: 8+ characters with upper case, lower case and a digit. */
  function isStrongPassword(value) {
    return value.length >= 8 &&
      /[A-Z]/.test(value) &&
      /[a-z]/.test(value) &&
      /\d/.test(value);
  }

  /* ---------------------------------------------------------------------
     Password visibility buttons
     --------------------------------------------------------------------- */

  /* Every [data-toggle-password] button shows or hides its target input. */
  document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.getElementById(button.getAttribute('data-toggle-password'));
      if (!input) { return; }
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.setAttribute('aria-label', show ? '隱藏密碼' : '顯示密碼');
      button.classList.toggle('is-on', show);
    });
  });

  /* ---------------------------------------------------------------------
     Live password rule checklist (register / reset)
     --------------------------------------------------------------------- */

  /* Tick the four password rules while the student types. */
  document.querySelectorAll('[data-pw-source]').forEach(function (input) {
    var list = document.getElementById(input.getAttribute('data-pw-source'));
    if (!list) { return; }

    function update() {
      var value = input.value;
      list.querySelector('[data-rule-check="length"]').classList.toggle('ok', value.length >= 8);
      list.querySelector('[data-rule-check="upper"]').classList.toggle('ok', /[A-Z]/.test(value));
      list.querySelector('[data-rule-check="lower"]').classList.toggle('ok', /[a-z]/.test(value));
      list.querySelector('[data-rule-check="digit"]').classList.toggle('ok', /\d/.test(value));
    }

    input.addEventListener('input', update);
    update();
  });

  /* ---------------------------------------------------------------------
     Sign-in page: email step -> password step
     --------------------------------------------------------------------- */

  var loginEmailForm = document.getElementById('loginEmailForm');
  var loginPasswordForm = document.getElementById('loginPasswordForm');

  if (loginEmailForm && loginPasswordForm) {
    var stepEmail = document.getElementById('stepEmail');
    var stepPassword = document.getElementById('stepPassword');
    var accountEmail = document.getElementById('loginAccountEmail');
    var emailInput = document.getElementById('email');

    loginEmailForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var email = emailInput.value.trim();

      if (!isEmail(email)) {
        showError(emailInput, '請輸入有效的電郵地址。');
        emailInput.focus();
        return;
      }

      clearError(emailInput);
      accountEmail.textContent = email;
      stepEmail.hidden = true;
      stepPassword.hidden = false;
      document.getElementById('password').focus();
    });

    loginPasswordForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var password = document.getElementById('password');

      if (password.value.length < 1) {
        showError(password, '請輸入密碼。');
        password.focus();
        return;
      }

      /* Static demo: a filled password continues to the portal. */
      window.location.href = 'index.html';
    });

    /* "返回" arrow and "使用其他帳戶" both return to the email step. */
    var loginBack = document.getElementById('loginBack');
    var useOtherAccount = document.getElementById('useOtherAccount');

    function backToEmail(event) {
      event.preventDefault();
      stepPassword.hidden = true;
      stepEmail.hidden = false;
      emailInput.focus();
      emailInput.select();
    }

    if (loginBack) { loginBack.addEventListener('click', backToEmail); }
    if (useOtherAccount) { useOtherAccount.addEventListener('click', backToEmail); }
  }

  /* ---------------------------------------------------------------------
     Registration page
     --------------------------------------------------------------------- */

  var registerForm = document.getElementById('registerForm');

  if (registerForm) {
    registerForm.addEventListener('submit', function (event) {
      event.preventDefault();

      var name = document.getElementById('name');
      var studentId = document.getElementById('student_id');
      var email = document.getElementById('email');
      var password = document.getElementById('password');
      var confirm = document.getElementById('confirm');
      var valid = true;
      var firstInvalid = null;

      /* Validate one field and remember the first problem for focus. */
      function check(input, ok, message) {
        if (!ok) {
          showError(input, message);
          valid = false;
          if (!firstInvalid) { firstInvalid = input; }
        } else {
          clearError(input);
        }
      }

      check(name, name.value.trim().length >= 2, '請輸入 2-60 個字元的姓名。');
      check(studentId, /^s\d{7}$/i.test(studentId.value.trim()), '學號格式不正確，例如 s2026001。');
      check(email, isEmail(email.value) && /@(student\.hkct\.edu\.hk|student\.ctihe\.edu\.hk|gmail\.com)$/i.test(email.value.trim()),
        '請使用 student.hkct.edu.hk、student.ctihe.edu.hk 或 gmail.com 地址。');
      check(password, isStrongPassword(password.value), '密碼需至少 8 個字元，並包含大寫、小寫字母及數字。');
      check(confirm, confirm.value === password.value && confirm.value !== '', '兩次輸入的密碼並不一致。');

      if (!valid) {
        firstInvalid.focus();
        return;
      }

      /* Static demo: replace the form with a success message. */
      var success = document.createElement('div');
      success.className = 'alert alert-success';
      success.setAttribute('role', 'status');
      success.innerHTML = '註冊成功（示範模式）。<a href="login.html">前往登入</a>';
      registerForm.parentElement.insertBefore(success, registerForm);
      registerForm.reset();
      registerForm.querySelectorAll('.pw-rules li').forEach(function (li) {
        li.classList.remove('ok');
      });
      success.scrollIntoView({ block: 'center', behavior: 'smooth' });
    });
  }

  /* ---------------------------------------------------------------------
     Forgot-password page: request -> verify -> reset
     --------------------------------------------------------------------- */

  var forgotRequestForm = document.getElementById('forgotRequestForm');
  var forgotVerifyForm = document.getElementById('forgotVerifyForm');
  var forgotResetForm = document.getElementById('forgotResetForm');

  if (forgotRequestForm && forgotVerifyForm && forgotResetForm) {
    var stepRequest = document.getElementById('stepRequest');
    var stepVerify = document.getElementById('stepVerify');
    var stepReset = document.getElementById('stepReset');
    var stepChip = document.getElementById('stepChip');
    var resetEmailText = document.getElementById('resetEmailText');
    var demoCode = document.getElementById('demoCode');
    var codeError = document.getElementById('codeError');

    /* The demo code is fixed so the flow can be tried without a mail server. */
    var DEMO_CODE = '482913';

    forgotRequestForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var email = document.getElementById('reset_email');

      if (!isEmail(email.value)) {
        showError(email, '請輸入有效的學校電郵或 Gmail 地址。');
        email.focus();
        return;
      }

      clearError(email);
      resetEmailText.textContent = email.value.trim();

      /* Step 3 repeats the same address once the code has been verified. */
      var resetEmailTextReset = document.getElementById('resetEmailTextReset');
      if (resetEmailTextReset) {
        resetEmailTextReset.textContent = email.value.trim();
      }

      demoCode.textContent = DEMO_CODE;

      stepRequest.hidden = true;
      stepVerify.hidden = false;
      stepChip.textContent = '步驟 2 / 3';
      document.getElementById('code').focus();
    });

    forgotVerifyForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var code = document.getElementById('code');

      if (!/^\d{6}$/.test(code.value.trim())) {
        codeError.hidden = false;
        codeError.textContent = '請輸入六位數驗證碼。';
        code.focus();
        return;
      }

      if (code.value.trim() !== DEMO_CODE) {
        codeError.hidden = false;
        codeError.textContent = '驗證碼不正確，示範碼為 ' + DEMO_CODE + '。';
        code.focus();
        return;
      }

      codeError.hidden = true;
      stepVerify.hidden = true;
      stepReset.hidden = false;
      stepChip.textContent = '步驟 3 / 3';
      document.getElementById('new_password').focus();
    });

    forgotResetForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var password = document.getElementById('new_password');
      var confirm = document.getElementById('new_confirm');
      var valid = true;

      if (!isStrongPassword(password.value)) {
        showError(password, '密碼需至少 8 個字元，並包含大寫、小寫字母及數字。');
        valid = false;
      } else {
        clearError(password);
      }

      if (confirm.value !== password.value || confirm.value === '') {
        showError(confirm, '兩次輸入的密碼並不一致。');
        valid = false;
      } else {
        clearError(confirm);
      }

      if (!valid) { return; }

      /* Static demo: show the closing message instead of saving a password. */
      var success = document.createElement('div');
      success.className = 'alert alert-success';
      success.setAttribute('role', 'status');
      success.innerHTML = '密碼已重設（示範模式）。<a href="login.html">使用新密碼登入</a>';
      forgotResetForm.parentElement.insertBefore(success, forgotResetForm);
      forgotResetForm.reset();
      forgotResetForm.hidden = true;
      success.scrollIntoView({ block: 'center', behavior: 'smooth' });
    });

    /* "重新申請" restarts the flow at step 1. */
    var restart = document.getElementById('forgotRestart');
    if (restart) {
      restart.addEventListener('click', function (event) {
        event.preventDefault();
        stepVerify.hidden = true;
        stepReset.hidden = true;
        stepRequest.hidden = false;
        stepChip.textContent = '步驟 1 / 3';
        codeError.hidden = true;
        forgotVerifyForm.reset();
      });
    }
  }
})();
