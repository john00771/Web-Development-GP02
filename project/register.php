<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : register.php
 * Purpose    : Account registration with front-end and server-side validation.
 *              New accounts are appended to data/users.xml with a bcrypt hash.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (current_user() !== null) {
    header('Location: index.php');
    exit;
}

$errors = [];
$old = ['name' => '', 'email' => '', 'student_id' => ''];
$flash = take_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim($_POST['name'] ?? '');
    $old['email'] = strtolower(trim($_POST['email'] ?? ''));
    $old['student_id'] = trim($_POST['student_id'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm'] ?? '');

    if (!csrf_valid()) {
        $errors['general'] = '工作階段已過期，請重新整理頁面再試。';
    }
    // Server-side validation - the second layer behind js/auth.js.
    if (!is_valid_name($old['name'])) {
        $errors['name'] = '請輸入有效的姓名（2-60 個字元，不可只有空白）。';
    }
    if (!is_valid_student_id($old['student_id'])) {
        $errors['student_id'] = '學號格式不正確，例如 s2026001。';
    }
    if (!is_valid_email($old['email'])) {
        $errors['email'] = '請使用學生電郵（student.hkct.edu.hk）或 Gmail 地址。';
    } elseif (find_user($old['email']) !== null) {
        $errors['email'] = '此電郵已註冊，請直接登入或使用其他電郵。';
    }
    if (!is_valid_password($password)) {
        $errors['password'] = password_policy_text();
    }
    if ($password !== $confirm) {
        $errors['confirm'] = '兩次輸入的密碼並不一致。';
    }

    if (!$errors) {
        if (add_user($old['name'], $old['email'], $old['student_id'], $password)) {
            flash_redirect('註冊成功！請使用新帳戶登入。', 'login.php');
        }
        $errors['general'] = '帳戶暫時無法儲存，請稍後再試。';
    }
}

$pageTitle = '建立帳戶';
$authWide = true;
include __DIR__ . '/includes/auth_header.php';
?>
      <h1 class="auth-title">建立帳戶</h1>
      <p class="auth-subtitle">註冊 HKCT 學生帳戶，以使用 CT Single Sign-On Portal。</p>

      <?php if ($flash): ?>
        <div class="alert alert-success" role="status"><?= e($flash) ?></div>
      <?php endif; ?>
      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error" role="alert"><?= e($errors['general']) ?></div>
      <?php endif; ?>

      <form action="register.php" method="post" novalidate id="registerForm">
        <?= csrf_field() ?>

        <div class="auth-form-grid">
          <div class="form-field">
            <label for="name">姓名 Name</label>
            <input type="text" id="name" name="name" value="<?= e($old['name']) ?>"
                   maxlength="60" autocomplete="name" required data-rule="name">
            <?php if (!empty($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
          </div>

          <div class="form-field">
            <label for="student_id">學號 Student ID</label>
            <input type="text" id="student_id" name="student_id" value="<?= e($old['student_id']) ?>"
                   maxlength="12" autocomplete="off" placeholder="s2026001" required data-rule="studentid">
            <?php if (!empty($errors['student_id'])): ?><p class="field-error"><?= e($errors['student_id']) ?></p><?php endif; ?>
          </div>

          <div class="form-field span-2">
            <label for="email">學生電郵 Student Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>"
                   autocomplete="email" placeholder="s2026001@student.hkct.edu.hk" required data-rule="email">
            <p class="field-hint">只接受 student.hkct.edu.hk、student.ctihe.edu.hk 或 gmail.com 地址。</p>
            <?php if (!empty($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
          </div>

          <div class="form-field">
            <label for="password">密碼 Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required data-rule="password">
            <?php if (!empty($errors['password'])): ?><p class="field-error"><?= e($errors['password']) ?></p><?php endif; ?>
            <ul class="pw-rules" id="pwRules">
              <li data-rule-check="length">至少 8 個字元</li>
              <li data-rule-check="upper">包含大寫字母</li>
              <li data-rule-check="lower">包含小寫字母</li>
              <li data-rule-check="digit">包含數字</li>
            </ul>
          </div>

          <div class="form-field">
            <label for="confirm">確認密碼 Confirm Password</label>
            <input type="password" id="confirm" name="confirm" autocomplete="new-password" required data-rule="confirm">
            <?php if (!empty($errors['confirm'])): ?><p class="field-error"><?= e($errors['confirm']) ?></p><?php endif; ?>
            <p class="field-hint">密碼只會以雜湊形式儲存，系統不會保存明文。</p>
          </div>
        </div>

        <div class="auth-actions" style="justify-content:flex-start;margin-top:12px">
          <button class="btn btn-primary" type="submit">建立帳戶</button>
        </div>
      </form>

      <p style="margin-top:22px;font-size:14px">
        <a class="auth-link" href="login.php">已有帳戶？登入</a>
      </p>

      <div class="auth-footer">
        <a href="login.php">登入</a>
        <a href="faq.php">常見問題</a>
        <a href="contact.php">聯絡我們</a>
      </div>
<?php include __DIR__ . '/includes/auth_footer.php'; ?>
