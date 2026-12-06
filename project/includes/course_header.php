<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/course_header.php
 * Purpose    : Blackboard course top bar (home, course switcher, breadcrumb)
 *              and the tab bar used by the course-content and assignment pages.
 */
require_once __DIR__ . '/auth.php';
require_login();

$pageTitle = $pageTitle ?? '課程';
$course = $course ?? null;
$activeTab = $activeTab ?? 'content';
$showTabs = $showTabs ?? true;
$crumb = $crumb ?? '';
$pageCss = $pageCss ?? [];
$user = current_user();
$userName = $user['name'] ?? '';
$courseId = $course ? (string)$course['id'] : '1';
$courseCode = $course ? (string)$course->code : '';
$courseTitle = $course ? (string)$course->title : '';
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Blackboard Learn - HKCT 港專課程內容">
  <title><?= e($pageTitle) ?> - Blackboard</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/blackboard.css">
  <link rel="stylesheet" href="css/course.css">
</head>

