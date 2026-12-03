/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : js/auth.js
 * Purpose    : Front-end validation for the sign-in, registration and
 *              forgot-password forms (the server checks everything again),
 *              plus the live password-rule checklist.
 */
(function () {
  'use strict';

  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var STUDENT_ID_RE = /^[A-Za-z]{0,2}\d{6,10}$/;
  var NAME_RE = /^[\p{L}][\p{L}\s.'-]{1,59}$/u;
  var ALLOWED_DOMAINS = ['student.hkct.edu.hk', 'student.ctihe.edu.hk', 'gmail.com'];

  /** Show or clear the inline error that follows a form control. */
  function setError(input, message) {
    var holder = input.closest('.form-field') || input.parentNode;
    var error = holder.querySelector('.field-error[data-js-error]');
    if (!message) {
      if (error) { error.remove(); }
      input.removeAttribute('aria-invalid');
      return;
    }
    if (!error) {
      error = document.createElement('p');
      error.className = 'field-error';
      error.setAttribute('data-js-error', '');
      holder.appendChild(error);
    }
    error.textContent = message;
    input.setAttribute('aria-invalid', 'true');
  }

  function emailDomain(email) {
    return email.split('@')[1] ? email.split('@')[1].toLowerCase() : '';
  }

  /** Password policy check used by the checklist and by registration. */
  function passwordChecks(value) {
    return {
      length: value.length >= 8,
      upper: /[A-Z]/.test(value),
      lower: /[a-z]/.test(value),
      digit: /[0-9]/.test(value)
    };
  }

  /** Paint the four password rule bullets for a password input. */
  function paintRules(input) {
    var form = input.form;
    if (!form) { return; }
    var list = form.querySelector('#pwRules');
    if (!list) { return; }
    var checks = passwordChecks(input.value);
    list.querySelectorAll('[data-rule-check]').forEach(function (li) {
      li.classList.toggle('ok', !!checks[li.getAttribute('data-rule-check')]);
    });
  }

  /* ---------- Login: email step ---------- */
  var emailForm = document.getElementById('loginEmailForm');
  if (emailForm) {
    emailForm.addEventListener('submit', function (event) {
      var input = emailForm.querySelector('#email');
      var value = input.value.trim();
      if (!EMAIL_RE.test(value)) {
        event.preventDefault();
        setError(input, '請輸入有效的電郵地址。');
        input.focus();
        return;
      }
      setError(input, '');
    });
  }

  /* ---------- Login: password step ---------- */
  var passwordForm = document.getElementById('loginPasswordForm');
  if (passwordForm) {
    passwordForm.addEventListener('submit', function (event) {
      var input = passwordForm.querySelector('#password');
      if (input.value === '') {
        event.preventDefault();
        setError(input, '請輸入密碼。');
        input.focus();
        return;
      }
      setError(input, '');
    });
  }

  /* ---------- Registration form ---------- */
  var registerForm = document.getElementById('registerForm');
  if (registerForm) {
    var passwordInput = registerForm.querySelector('#password');
    var confirmInput = registerForm.querySelector('#confirm');

    if (passwordInput) {
      passwordInput.addEventListener('input', function () { paintRules(passwordInput); });
      paintRules(passwordInput);
    }

    registerForm.addEventListener('submit', function (event) {
      var valid = true;
      var firstInvalid = null;

      function fail(input, message) {
        setError(input, message);
        valid = false;
        if (!firstInvalid) { firstInvalid = input; }
      }

      var name = registerForm.querySelector('#name');
      var studentId = registerForm.querySelector('#student_id');
      var email = registerForm.querySelector('#email');

      if (!NAME_RE.test(name.value.trim())) {
        fail(name, '請輸入有效的姓名（2-60 個字元）。');
      } else { setError(name, ''); }

      if (!STUDENT_ID_RE.test(studentId.value.trim())) {
        fail(studentId, '學號格式不正確，例如 s2026001。');
      } else { setError(studentId, ''); }

      if (!EMAIL_RE.test(email.value.trim())) {
        fail(email, '請輸入有效的電郵地址。');
      } else if (ALLOWED_DOMAINS.indexOf(emailDomain(email.value.trim())) === -1) {
        fail(email, '只接受學生電郵或 gmail.com 地址。');
      } else { setError(email, ''); }

      var checks = passwordChecks(passwordInput.value);
      if (!checks.length || !checks.upper || !checks.lower || !checks.digit) {
        fail(passwordInput, '密碼至少 8 個字元，並包含大寫、小寫字母及數字。');
      } else { setError(passwordInput, ''); }

      if (confirmInput.value !== passwordInput.value || confirmInput.value === '') {
        fail(confirmInput, '兩次輸入的密碼並不一致。');
      } else { setError(confirmInput, ''); }

      if (!valid) {
        event.preventDefault();
        if (firstInvalid) { firstInvalid.focus(); }
      }
    });
  }

  /* ---------- Forgot password: request / verify / reset ---------- */
  var requestForm = document.getElementById('forgotRequestForm');
  if (requestForm) {
    requestForm.addEventListener('submit', function (event) {
      var input = requestForm.querySelector('#email');
      if (!EMAIL_RE.test(input.value.trim())) {
        event.preventDefault();
        setError(input, '請輸入有效的電郵地址。');
        input.focus();
      } else { setError(input, ''); }
    });
  }

  var verifyForm = document.getElementById('forgotVerifyForm');
  if (verifyForm) {
    verifyForm.addEventListener('submit', function (event) {
      var input = verifyForm.querySelector('#code');
      if (!/^\d{6}$/.test(input.value.trim())) {
        event.preventDefault();
        setError(input, '請輸入六位數字驗證碼。');
        input.focus();
      } else { setError(input, ''); }
    });
  }

  var resetForm = document.getElementById('forgotResetForm');
  if (resetForm) {
    var resetPassword = resetForm.querySelector('#password');
    var resetConfirm = resetForm.querySelector('#confirm');
    if (resetPassword) {
      resetPassword.addEventListener('input', function () { paintRules(resetPassword); });
      paintRules(resetPassword);
    }
    resetForm.addEventListener('submit', function (event) {
      var checks = passwordChecks(resetPassword.value);
      if (!checks.length || !checks.upper || !checks.lower || !checks.digit) {
        event.preventDefault();
        setError(resetPassword, '密碼至少 8 個字元，並包含大寫、小寫字母及數字。');
        resetPassword.focus();
        return;
      }
      if (resetConfirm.value !== resetPassword.value) {
        event.preventDefault();
        setError(resetConfirm, '兩次輸入的密碼並不一致。');
        resetConfirm.focus();
        return;
      }
      setError(resetPassword, '');
      setError(resetConfirm, '');
    });
  }

  /* ---------- "登入選項" information (demo only) ---------- */
  var optionsButton = document.getElementById('loginOptions');
  if (optionsButton) {
    optionsButton.addEventListener('click', function () {
      var note = document.getElementById('loginOptionsNote');
      if (note) { note.remove(); return; }
      note = document.createElement('p');
      note.id = 'loginOptionsNote';
      note.className = 'field-hint';
      note.textContent = '示範網站只提供密碼登入；正式環境可加入 Windows Hello 或安全性金鑰。';
      optionsButton.insertAdjacentElement('afterend', note);
    });
  }
})();
