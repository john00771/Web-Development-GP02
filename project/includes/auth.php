<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/auth.php
 * Purpose    : Session guards shared by the SSO and Blackboard pages.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

/**
 * Return the logged-in user data kept in the session, or null.
 *
 * The shape is validated on every request. Sessions created by an older build
 * (which stored only the email string) or a session missing the profile fields
 * are discarded so the visitor is sent back to the sign-in page instead of
 * seeing an SSO page with an empty user name.
 *
 * @return array|null ['email','name','student_id']
 */
function current_user()
{
    $user = $_SESSION['user'] ?? null;
    $version = $_SESSION['auth_version'] ?? 0;
    if (!is_array($user)
        || $version !== SESSION_VERSION
        || empty($user['email'])
        || empty($user['name'])) {
        unset($_SESSION['user'], $_SESSION['auth_version']);
        return null;
    }
    return $user;
}

/**
 * Stop anonymous visitors from opening a protected page.
 * The requested page is remembered so login can send the user back.
 * @return void
 */
function require_login()
{
    if (current_user() !== null) {
        return;
    }
    $next = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $query = $_SERVER['QUERY_STRING'] ?? '';
    if ($query !== '') {
        $next .= '?' . $query;
    }
    $_SESSION['after_login'] = $next;
    header('Location: login.php');
    exit;
}

/**
 * Return the page to open after a successful login (local pages only).
 * @return string
 */
function after_login_target()
{
    $target = $_SESSION['after_login'] ?? 'index.php';
    unset($_SESSION['after_login']);
    // Only allow simple local page names to prevent an open redirect.
    if (!preg_match('/^[a-z0-9_\-]+\.php(\?[a-z0-9_\-=&%]*)?$/i', $target)) {
        return 'index.php';
    }
    return $target;
}
