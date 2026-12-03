<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : login.php
 * Purpose    : Two-step sign-in page reproduced from the reference Microsoft
 *              login screen. Step 1 checks the email against data/users.xml,
 *              step 2 verifies the password hash and creates the session.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Already signed in: the portal is the only sensible destination.
if (current_user() !== null) {
    header('Location: index.php');
    exit;
}

// "使用其他帳戶" / "返回" clears the pending email.
if (isset($_GET['restart'])) {
    unset($_SESSION['login_email']);
    header('Location: login.php');
    exit;
}

$step = isset($_SESSION['login_email']) ? 'password' : 'email';
$error = '';
$email = $_SESSION['login_email'] ?? '';
$flash = take_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = '工作階段已過期，請重新整理頁面再試。';
    } elseif (($_POST['step'] ?? '') === 'email') {
        // Step 1 - validate the email and make sure the account exists.
        $email = strtolower(trim($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = '請輸入有效的電郵地址。';
        } elseif (find_user($email) === null) {
            $error = '找不到此帳戶。請檢查電郵地址，或先建立新帳戶。';
        } else {
            $_SESSION['login_email'] = $email;
            header('Location: login.php');
            exit;
        }
    } elseif (($_POST['step'] ?? '') === 'password') {
        // Step 2 - compare the password with the bcrypt hash in users.xml.
        $email = $_SESSION['login_email'] ?? '';
        $password = (string)($_POST['password'] ?? '');
        $user = $email !== '' ? find_user($email) : null;
        if ($user === null) {
            unset($_SESSION['login_email']);
            $error = '工作階段已過期，請重新輸入電郵。';
            $step = 'email';
        } elseif (!password_verify($password, (string)$user->password)) {
            $error = '帳號或密碼不正確。';
        } else {
            // Success: store the minimum profile in the session.
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'email' => (string)$user->email,
                'name' => (string)$user->name,
                'student_id' => (string)$user->student_id,
            ];
            $_SESSION['auth_version'] = SESSION_VERSION;
            unset($_SESSION['login_email']);
            header('Location: ' . after_login_target());
            exit;
        }
    }
}

$pageTitle = $step === 'password' ? '輸入密碼' : '登入';
include __DIR__ . '/includes/auth_header.php';
?>
    <?php if ($flash): ?>
      <div class="alert alert-success"><?= e($flash) ?></div>
    <?php endif; ?>

    <?php if ($step === 'email'): ?>
      <h1 class="auth-title">登入</h1>

      <?php if ($error): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form action="login.php" method="post" novalidate id="loginEmailForm">
        <?= csrf_field() ?>
        <input type="hidden" name="step" value="email">
        <div class="field-underline">
          <label for="email">電子郵件</label>
          <input type="email" id="email" name="email" value="<?= e($email) ?>"
                 autocomplete="username" inputmode="email" required autofocus>
        </div>

        <a class="auth-link" href="forgot.php">無法存取您的帳戶嗎？</a>

        <div class="auth-actions">
          <button class="btn btn-primary" type="submit">下一步</button>
        </div>
      </form>

      <p class="auth-register">還沒有帳戶？<a href="register.php">立即建立帳戶</a></p>

      <div class="auth-help">
        <strong>需要幫助?</strong>
        <a href="faq.php">登入說明</a>
        <a href="contact.php">聯絡資訊科技服務中心</a>
      </div>

      <button class="auth-options" type="button" id="loginOptions">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
          <circle cx="8.5" cy="12" r="3"></circle>
          <path d="M11.5 12H21M18 12v3M15 12v2"></path>
        </svg>
        登入選項
      </button>

      <p class="auth-demo">
        示範帳戶：<code><?= e(DEMO_EMAIL) ?></code> / <code><?= e(DEMO_PASSWORD) ?></code>
      </p>

      <div class="auth-footer">
        <a href="register.php">建立帳戶</a>
        <a href="forgot.php">無法登入</a>
        <a href="faq.php">私隱與 Cookie</a>
        <a href="contact.php">使用條款</a>
      </div>

    <?php else: ?>
      <!-- Step 2: password for the account chosen in step 1. -->
      <div class="auth-account">
        <a class="auth-back" href="login.php?restart=1" aria-label="返回" title="返回">&#8592;</a>
        <span><?= e($email) ?></span>
      </div>

      <h1 class="auth-title">輸入密碼</h1>

      <?php if ($error): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form action="login.php" method="post" novalidate id="loginPasswordForm">
        <?= csrf_field() ?>
        <input type="hidden" name="step" value="password">
        <div class="field-underline">
          <label for="password">密碼</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required autofocus>
        </div>

        <a class="auth-link" href="forgot.php">忘記密碼？</a>

        <div class="auth-actions">
          <button class="btn btn-primary" type="submit">登入</button>
        </div>
      </form>

      <p style="margin-top:26px">
        <a class="auth-link" href="login.php?restart=1">使用其他帳戶</a>
      </p>

      <div class="auth-help">
        <strong>需要幫助?</strong>
        <a href="contact.php">聯絡資訊科技服務中心</a>
      </div>
    <?php endif; ?>
<?php include __DIR__ . '/includes/auth_footer.php'; ?>
