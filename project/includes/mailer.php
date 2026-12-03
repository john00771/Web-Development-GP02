<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/mailer.php
 * Purpose    : Send the forgot-password verification code over Gmail SMTP
 *              using PHPMailer (Composer). When no SMTP configuration or no
 *              vendor/autoload.php is available, it falls back to PHP mail().
 */

require_once __DIR__ . '/config.php';

/**
 * Read the SMTP settings.
 *
 * Priority:
 *   1. includes/mail_config.local.php  (local secrets, never submitted)
 *   2. HKCT_SMTP_USER / HKCT_SMTP_PASS environment variables
 *
 * @return array|null Settings, or null when SMTP is not configured.
 */
function hkct_mail_config()
{
    static $config = false;
    if ($config !== false) {
        return $config;
    }

    $localFile = __DIR__ . '/mail_config.local.php';
    if (is_file($localFile)) {
        $loaded = require $localFile;
        if (is_array($loaded) && !empty($loaded['username']) && !empty($loaded['password'])) {
            $config = $loaded;
            return $config;
        }
    }

    $username = getenv('HKCT_SMTP_USER');
    $password = getenv('HKCT_SMTP_PASS');
    if ($username && $password) {
        $config = [
            'host' => getenv('HKCT_SMTP_HOST') ?: 'smtp.gmail.com',
            'port' => (int)(getenv('HKCT_SMTP_PORT') ?: 587),
            'secure' => getenv('HKCT_SMTP_SECURE') ?: 'tls',
            'username' => $username,
            'password' => $password,
            'from' => getenv('HKCT_SMTP_FROM') ?: $username,
            'from_name' => getenv('HKCT_SMTP_FROM_NAME') ?: 'HKCT SSO',
        ];
        return $config;
    }

    $config = null;
    return null;
}

/**
 * Send the six-digit password-reset code to a student's mailbox.
 *
 * @param string $to   Recipient email address (already validated).
 * @param string $code Six-digit verification code.
 * @return bool True when the message was handed to the SMTP server / mail().
 */
function send_verification_email($to, $code)
{
    $subject = 'HKCT SSO 密碼重設驗證碼 / Password reset code';
    $body = "您好，\n\n"
          . "您的 HKCT SSO 密碼重設驗證碼是：{$code}\n"
          . "此驗證碼 10 分鐘內有效，請勿轉發給他人。\n\n"
          . "Hello, your HKCT SSO password reset code is {$code}.\n"
          . "It expires in 10 minutes.\n\n"
          . "HKCT 資訊科技服務中心 / IT Service Centre\n";

    $config = hkct_mail_config();
    $autoload = __DIR__ . '/../vendor/autoload.php';

    if ($config !== null && is_file($autoload)) {
        require_once $autoload;
        if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            return send_verification_with_phpmailer($config, $to, $subject, $body);
        }
    }

    // Fallback for machines without Composer/PHPMailer (e.g. Fake Sendmail).
    return send_verification_with_mail($to, $subject, $body);
}

/**
 * Send one plain-text message through PHPMailer + SMTP.
 *
 * @param array  $config  SMTP settings from hkct_mail_config().
 * @param string $to      Recipient.
 * @param string $subject Subject line.
 * @param string $body    Plain-text body.
 * @return bool
 */
function send_verification_with_phpmailer($config, $to, $subject, $body)
{
    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $config['host'] ?? 'smtp.gmail.com';
        $mail->Port = (int)($config['port'] ?? 587);
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = str_replace(' ', '', (string)$config['password']);
        $mail->SMTPSecure = (($config['secure'] ?? 'tls') === 'ssl')
            ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
            : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 15;
        $mail->SMTPDebug = 0;

        $mail->setFrom(
            $config['from'] ?? $config['username'],
            $config['from_name'] ?? 'HKCT SSO'
        );
        $mail->addAddress($to);
        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        return true;
    } catch (\Throwable $error) {
        // Keep the technical reason in the PHP error log, never on screen.
        error_log('HKCT SSO mail error: ' . $error->getMessage());
        return false;
    }
}

/**
 * Fallback sender using PHP mail() (requires a configured sendmail/SMTP).
 *
 * @param string $to      Recipient.
 * @param string $subject Subject line.
 * @param string $body    Plain-text body.
 * @return bool
 */
function send_verification_with_mail($to, $subject, $body)
{
    $headers = 'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM . ">\r\n"
             . 'Reply-To: ' . MAIL_FROM . "\r\n"
             . "Content-Type: text/plain; charset=UTF-8\r\n";
    return @mail($to, $subject, $body, $headers);
}
