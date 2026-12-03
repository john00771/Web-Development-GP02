<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/mail_config.example.php
 * Purpose    : Template for the local Gmail SMTP settings used by PHPMailer.
 *              Copy this file to mail_config.local.php and fill in your own
 *              Gmail address + 16-character Google App Password.
 *
 *              DO NOT commit mail_config.local.php: it contains a secret.
 */

return [
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'secure' => 'tls',                       // 'tls' (587) or 'ssl' (465)
    'username' => 'your.address@gmail.com',   // full Gmail address
    'password' => 'your 16 character app password',
    'from' => 'your.address@gmail.com',       // must match the Gmail account
    'from_name' => 'HKCT SSO',
];
