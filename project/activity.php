<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : activity.php
 * Purpose    : Legacy URL kept for compatibility. The item-detail page is now
 *              homework.php (Blackboard assignment view), so old links such as
 *              activity.php?id=100 are redirected there.
 */
require_once __DIR__ . '/includes/config.php';

$id = trim($_GET['id'] ?? '');
if ($id !== '' && preg_match('/^[0-9]+$/', $id)) {
    header('Location: homework.php?id=' . urlencode($id));
} else {
    header('Location: activities.php');
}
exit;
