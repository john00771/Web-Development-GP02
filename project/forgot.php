<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : forgot.php
 * Purpose    : Forgot-password flow in three steps: (1) request a code that is
 *              emailed to the student's Gmail, (2) verify the six-digit code,
 *              (3) set a new password which is written back to users.xml.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/mailer.php';

if (current_user() !== null) {
    header('Location: index.php');
    exit;
}

// Starting over clears any half-finished reset attempt.
if (isset($_GET['restart'])) {
    unset($_SESSION['reset_email'], $_SESSION['reset_code'], $_SESSION['reset_expiry'],
        $_SESSION['reset_attempts'], $_SESSION['reset_verified'], $_SESSION['reset_sent']);
    header('Location: forgot.php');
    exit;
}

$error = '';
$notice = '';
$flash = take_flash();

// Work out which step is active from the session state.
if (!empty($_SESSION['reset_verified'])) {
    $step = 'reset';
} elseif (!empty($_SESSION['reset_code'])) {
    $step = 'verify';
} else {
    $step = 'request';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted = $_POST['step'] ?? '';

    if (!csrf_valid()) {
        $error = '工作階段已過期，請重新整理頁面再試。';
    } elseif ($posted === 'request') {
        // ---------- Step 1: request a verification code ----------
        $email = strtolower(trim($_POST['email'] ?? ''));
        if (!is_valid_email($email)) {
            $error = '請輸入有效的學校電郵或 Gmail 地址。';
        } elseif (find_user($email) === null) {
            $error = '此電郵尚未註冊，請先建立帳戶。';
        } else {
            $code = generate_verification_code();
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_code'] = $code;
            $_SESSION['reset_expiry'] = time() + 600; // valid for 10 minutes
            $_SESSION['reset_attempts'] = 0;
            $_SESSION['reset_verified'] = false;
            $_SESSION['reset_sent'] = send_verification_email($email, $code);
            header('Location: forgot.php');
            exit;
        }
    } elseif ($posted === 'verify') {
        // ---------- Step 2: check the code ----------
        $code = trim($_POST['code'] ?? '');
        $stored = (string)($_SESSION['reset_code'] ?? '');
        $expiry = (int)($_SESSION['reset_expiry'] ?? 0);
        $attempts = (int)($_SESSION['reset_attempts'] ?? 0);

        if ($stored === '' || empty($_SESSION['reset_email'])) {
            $error = '請先輸入電郵以取得驗證碼。';
            $step = 'request';
        } elseif (time() > $expiry) {
            $error = '驗證碼已過期，請重新申請。';
        } elseif ($attempts >= 5) {
            $error = '嘗試次數過多，請重新申請驗證碼。';
        } elseif (!preg_match('/^\d{6}$/', $code) || !hash_equals($stored, $code)) {
            $_SESSION['reset_attempts'] = $attempts + 1;
            $error = '驗證碼不正確，請再試一次。';
        } else {
            $_SESSION['reset_verified'] = true;
            unset($_SESSION['reset_code'], $_SESSION['reset_expiry'], $_SESSION['reset_attempts']);
            flash_redirect('驗證成功，請設定新密碼。', 'forgot.php');
        }
    } elseif ($posted === 'reset') {
        // ---------- Step 3: set the new password ----------
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm'] ?? '');

        if (empty($_SESSION['reset_verified']) || empty($_SESSION['reset_email'])) {
            $error = '請先完成驗證碼驗證。';
            $step = 'verify';
        } elseif (!is_valid_password($password)) {
            $error = password_policy_text();
        } elseif ($password !== $confirm) {
            $error = '兩次輸入的密碼並不一致。';
        } elseif (update_user_password((string)$_SESSION['reset_email'], $password)) {
            unset($_SESSION['reset_email'], $_SESSION['reset_code'], $_SESSION['reset_expiry'],
                $_SESSION['reset_attempts'], $_SESSION['reset_verified'], $_SESSION['reset_sent']);
            flash_redirect('密碼已重設，請使用新密碼登入。', 'login.php');
        } else {
            $error = '密碼暫時無法更新，請稍後再試。';
        }
    }
}

// Reload the step after an error inside a POST branch.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_SESSION['reset_verified'])) {
        $step = 'reset';
    } elseif (!empty($_SESSION['reset_code'])) {
        $step = 'verify';
    } else {
        $step = 'request';
    }
}

if ($step === 'verify') {
    $notice = !empty($_SESSION['reset_sent'])
        ? '驗證碼已寄至 ' . ($_SESSION['reset_email'] ?? '') . '。'
        : '未能透過 Gmail 寄出驗證碼，請使用下方的示範驗證碼。';
}

$pageTitle = '重設密碼';
$authWide = true;
include __DIR__ . '/includes/auth_header.php';
?>
      <span class="auth-step">步驟 <?= $step === 'request' ? '1' : ($step === 'verify' ? '2' : '3') ?> / 3</span>
      <h1 class="auth-title">
        <?= $step === 'request' ? '重設密碼' : ($step === 'verify' ? '輸入驗證碼' : '設定新密碼') ?>
      </h1>

      <?php if ($step === 'request'): ?>
        <p class="auth-subtitle">輸入你的學校 Gmail，我們會把六位數驗證碼寄到該信箱。</p>
      <?php elseif ($step === 'verify'): ?>
        <p class="auth-subtitle"><?= e($notice) ?>驗證碼 10 分鐘內有效，最多可嘗試 5 次。</p>
      <?php else: ?>
        <p class="auth-subtitle">請為 <?= e($_SESSION['reset_email'] ?? '') ?> 設定新密碼。</p>
      <?php endif; ?>

      <?php if ($flash): ?>
        <div class="alert alert-success" role="status"><?= e($flash) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <?php if ($step === 'request'): ?>
        <form action="forgot.php" method="post" novalidate id="forgotRequestForm">
          <?= csrf_field() ?>
          <input type="hidden" name="step" value="request">
          <div class="form-field">
            <label for="email">學生電郵 Student Email</label>
            <input type="email" id="email" name="email" placeholder="s2026001@student.hkct.edu.hk"
                   autocomplete="email" required data-rule="email">
          </div>
          <div class="auth-actions" style="justify-content:flex-start;margin-top:6px">
            <button class="btn btn-primary" type="submit">寄出驗證碼</button>
          </div>
        </form>

      <?php elseif ($step === 'verify'): ?>
        <?php if (empty($_SESSION['reset_sent'])): ?>
          <div class="alert alert-warning">
            未能透過 Gmail SMTP 寄出驗證碼。請檢查
            <code>includes/mail_config.local.php</code> 的帳號及應用程式密碼，
            或查看 PHP error log。示範時可先使用下方驗證碼完成流程。
          </div>
        <?php endif; ?>
        <?php if ((SHOW_VERIFY_CODE_IN_DEMO || empty($_SESSION['reset_sent'])) && !empty($_SESSION['reset_code'])): ?>
          <div class="alert alert-info auth-code-alert">
            <strong>示範驗證碼：<span style="font-size:18px;letter-spacing:4px"><?= e($_SESSION['reset_code']) ?></span></strong>
            <span style="display:block;margin-top:4px;font-size:12px">
              <?= !empty($_SESSION['reset_sent']) ? '示範模式：驗證碼亦顯示於畫面。' : '電郵未能寄出，請使用此示範碼。' ?>
            </span>
          </div>
        <?php endif; ?>

        <form action="forgot.php" method="post" novalidate id="forgotVerifyForm">
          <?= csrf_field() ?>
          <input type="hidden" name="step" value="verify">
          <div class="form-field">
            <label for="code">六位數驗證碼 Verification Code</label>
            <input type="text" id="code" name="code" inputmode="numeric" pattern="[0-9]{6}"
                   maxlength="6" autocomplete="one-time-code" placeholder="000000" required
                   style="font-size:20px;letter-spacing:6px">
          </div>
          <div class="auth-actions" style="justify-content:flex-start;margin-top:6px">
            <button class="btn btn-primary" type="submit">驗證</button>
            <a class="auth-link" href="forgot.php?restart=1" style="margin-left:18px;align-self:center">重新申請</a>
          </div>
        </form>

      <?php else: ?>
        <form action="forgot.php" method="post" novalidate id="forgotResetForm">
          <?= csrf_field() ?>
          <input type="hidden" name="step" value="reset">
          <div class="form-field">
            <label for="password">新密碼 New Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required data-rule="password">
            <ul class="pw-rules" id="pwRules">
              <li data-rule-check="length">至少 8 個字元</li>
              <li data-rule-check="upper">包含大寫字母</li>
              <li data-rule-check="lower">包含小寫字母</li>
              <li data-rule-check="digit">包含數字</li>
            </ul>
          </div>
          <div class="form-field">
            <label for="confirm">確認新密碼 Confirm Password</label>
            <input type="password" id="confirm" name="confirm" autocomplete="new-password" required data-rule="confirm">
          </div>
          <div class="auth-actions" style="justify-content:flex-start;margin-top:6px">
            <button class="btn btn-primary" type="submit">重設密碼</button>
          </div>
        </form>
      <?php endif; ?>

      <p style="margin-top:22px;font-size:14px">
        <a class="auth-link" href="login.php">返回登入</a>
      </p>

      <div class="auth-footer">
        <a href="register.php">建立帳戶</a>
        <a href="faq.php">常見問題</a>
        <a href="contact.php">聯絡我們</a>
      </div>
<?php include __DIR__ . '/includes/auth_footer.php'; ?>
