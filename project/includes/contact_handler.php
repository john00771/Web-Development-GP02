<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/contact_handler.php
 * Purpose    : One shared handler for the contact form, used both by the
 *              Contact page and by the contact section embedded in the SSO
 *              portal. It validates the input, writes data/messages.xml and
 *              redirects back to the page that submitted the form.
 *
 *              Set $contactSource = 'contact' before including it on
 *              contact.php; the default is the SSO portal ('index').
 */
require_once __DIR__ . '/functions.php';

$contactSource = $contactSource ?? 'index';
$contactAction = $contactSource === 'contact' ? 'contact.php' : 'index.php';
$contactErrors = [];
$contactSuccess = '';
$contactOld = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

// Show the one-time success message after the redirect (POST -> redirect -> GET).
if (isset($_GET['sent']) && !empty($_SESSION['contact_success'])) {
    $contactSuccess = (string)$_SESSION['contact_success'];
    unset($_SESSION['contact_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'contact') {
    $contactOld['name'] = trim($_POST['name'] ?? '');
    $contactOld['email'] = trim($_POST['email'] ?? '');
    $contactOld['subject'] = trim($_POST['subject'] ?? '');
    $contactOld['message'] = trim($_POST['message'] ?? '');

    if (!csrf_valid()) {
        $contactErrors['general'] = '工作階段已過期，請重新整理頁面再送出。';
    }
    if ($contactOld['name'] === '' || mb_strlen($contactOld['name']) > 60) {
        $contactErrors['name'] = '請輸入姓名（最多 60 個字元）。';
    }
    if (!filter_var($contactOld['email'], FILTER_VALIDATE_EMAIL)) {
        $contactErrors['email'] = '請輸入有效的電郵地址。';
    }
    if (mb_strlen($contactOld['subject']) > 120) {
        $contactErrors['subject'] = '主題最多 120 個字元。';
    }
    if (mb_strlen($contactOld['message']) < 10) {
        $contactErrors['message'] = '請輸入至少 10 個字元的訊息。';
    } elseif (mb_strlen($contactOld['message']) > 2000) {
        $contactErrors['message'] = '訊息最多 2000 個字元。';
    }

    if (!$contactErrors) {
        if (add_message($contactOld['name'], $contactOld['email'], $contactOld['subject'], $contactOld['message'])) {
            $_SESSION['contact_success'] = '感謝您的來信！資訊科技服務中心會於兩個工作日內回覆。';
            header('Location: ' . $contactAction . '?sent=1#contact');
            exit;
        }
        $contactErrors['general'] = '訊息暫時無法儲存，請稍後再試。';
    }
}
