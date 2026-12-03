<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/functions.php
 * Purpose    : Shared XML reading/writing, validation and query helpers.
 *              Keeping this logic here means no page copy-pastes XML code.
 */

require_once __DIR__ . '/config.php';

/* -------------------------------------------------------------------------
 * Output / request helpers
 * ---------------------------------------------------------------------- */

/**
 * Escape a value before printing it inside HTML (prevents XSS).
 * @param mixed $value Raw value.
 * @return string Escaped value.
 */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Return the CSRF token for this session, creating it on first use.
 * @return string 64-character token.
 */
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Render the hidden CSRF input included in every state-changing form.
 * @return string Ready-to-print HTML.
 */
function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Check the CSRF token sent with a POST request.
 * @return bool True when the token is present and valid.
 */
function csrf_valid()
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

/**
 * Store a one-time flash message and redirect to another page.
 * @param string $message Message to show once.
 * @param string $location Target page.
 * @return void
 */
function flash_redirect($message, $location)
{
    $_SESSION['flash'] = $message;
    header('Location: ' . $location);
    exit;
}

/**
 * Read and clear the one-time flash message.
 * @return string|null Message or null.
 */
function take_flash()
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

/* -------------------------------------------------------------------------
 * XML database helpers
 * ---------------------------------------------------------------------- */

/**
 * Load an XML file with entity expansion disabled (safe against XXE).
 * @param string $file Absolute path.
 * @return SimpleXMLElement|null Parsed XML or null when missing/broken.
 */
function load_xml($file)
{
    if (!is_file($file)) {
        return null;
    }
    $previous = libxml_use_internal_errors(true);
    $xml = simplexml_load_file($file, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    return ($xml === false) ? null : $xml;
}

/**
 * Open an XML file for writing, creating its root element when necessary.
 * @param string $file    Absolute path.
 * @param string $rootTag Root element name used for a new file.
 * @return DOMDocument
 */
function open_xml_for_write($file, $rootTag)
{
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    if (is_file($file)) {
        $dom->load($file);
    }
    if (!$dom->documentElement) {
        $dom->appendChild($dom->createElement($rootTag));
    }
    return $dom;
}

/**
 * Save a DOMDocument as formatted XML.
 * @param DOMDocument $dom  Document to save.
 * @param string      $file Absolute destination path.
 * @return bool True on success.
 */
function save_xml($dom, $file)
{
    $dom->formatOutput = true;
    return $dom->save($file) !== false;
}

/**
 * Append a child element with a text value, safely escaped by DOM.
 * @param DOMDocument $dom   Parent document.
 * @param DOMElement  $parent Parent node.
 * @param string      $tag    Element name.
 * @param string      $value  Text content.
 * @return DOMElement The new node.
 */
function append_text($dom, $parent, $tag, $value)
{
    $node = $dom->createElement($tag);
    $node->appendChild($dom->createTextNode((string)$value));
    $parent->appendChild($node);
    return $node;
}

/* -------------------------------------------------------------------------
 * Validation
 * ---------------------------------------------------------------------- */

/**
 * Validate an email address and restrict it to the allowed student domains.
 * @param string $email Address to test.
 * @return bool
 */
function is_valid_email($email)
{
    $email = trim((string)$email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $domain = strtolower(substr(strrchr($email, '@'), 1));
    return in_array($domain, ALLOWED_EMAIL_DOMAINS, true);
}

/**
 * Check the password policy: at least 8 characters, one uppercase letter,
 * one lowercase letter and one digit.
 * @param string $password Raw password.
 * @return bool
 */
function is_valid_password($password)
{
    return strlen((string)$password) >= 8
        && preg_match('/[A-Z]/', $password) === 1
        && preg_match('/[a-z]/', $password) === 1
        && preg_match('/[0-9]/', $password) === 1;
}

/**
 * Human readable password policy used by every form.
 * @return string
 */
function password_policy_text()
{
    return '密碼至少 8 個字元，並須包含大寫字母、小寫字母及數字。';
}

/**
 * Validate a person's name: letters (any language), spaces and simple marks.
 * @param string $name Name to test.
 * @return bool
 */
function is_valid_name($name)
{
    return preg_match('/^[\p{L}][\p{L}\s.\'-]{1,59}$/u', trim((string)$name)) === 1;
}

/**
 * Validate a student id such as s123456 (optional letters + 6-10 digits).
 * @param string $studentId ID to test.
 * @return bool
 */
function is_valid_student_id($studentId)
{
    return preg_match('/^[A-Za-z]{0,2}\d{6,10}$/', trim((string)$studentId)) === 1;
}

/* -------------------------------------------------------------------------
 * Users (data/users.xml)
 * ---------------------------------------------------------------------- */

/**
 * Find a user node by email address (case-insensitive).
 * @param string $email Email to look for.
 * @return SimpleXMLElement|null
 */
function find_user($email)
{
    $users = load_xml(USERS_FILE);
    if (!$users) {
        return null;
    }
    foreach ($users->user as $user) {
        if (strcasecmp((string)$user->email, trim((string)$email)) === 0) {
            return $user;
        }
    }
    return null;
}

/**
 * Create a user account in data/users.xml with a hashed password.
 * @param string $name       Display name.
 * @param string $email      Unique email address.
 * @param string $studentId  Student number.
 * @param string $password   Plain password (hashed here, never stored raw).
 * @return bool
 */
function add_user($name, $email, $studentId, $password)
{
    $dom = open_xml_for_write(USERS_FILE, 'users');
    $root = $dom->documentElement;

    $maxId = 0;
    foreach ($dom->getElementsByTagName('user') as $node) {
        $maxId = max($maxId, (int)$node->getAttribute('id'));
    }

    $user = $dom->createElement('user');
    $user->setAttribute('id', (string)($maxId + 1));
    append_text($dom, $user, 'name', $name);
    append_text($dom, $user, 'email', strtolower($email));
    append_text($dom, $user, 'student_id', $studentId);
    append_text($dom, $user, 'password', password_hash($password, PASSWORD_DEFAULT));
    append_text($dom, $user, 'created_at', date('Y-m-d H:i'));
    $root->appendChild($user);

    return save_xml($dom, USERS_FILE);
}

/**
 * Replace a user's password hash (used by the reset-password flow).
 * @param string $email    Account email.
 * @param string $password New plain password.
 * @return bool
 */
function update_user_password($email, $password)
{
    if (!is_file(USERS_FILE)) {
        return false;
    }
    $dom = open_xml_for_write(USERS_FILE, 'users');
    foreach ($dom->getElementsByTagName('user') as $user) {
        $emailNode = $user->getElementsByTagName('email')->item(0);
        if ($emailNode && strcasecmp($emailNode->textContent, $email) === 0) {
            $passwordNode = $user->getElementsByTagName('password')->item(0);
            if (!$passwordNode) {
                return false;
            }
            while ($passwordNode->firstChild) {
                $passwordNode->removeChild($passwordNode->firstChild);
            }
            $passwordNode->appendChild($dom->createTextNode(password_hash($password, PASSWORD_DEFAULT)));
            return save_xml($dom, USERS_FILE);
        }
    }
    return false;
}

/* -------------------------------------------------------------------------
 * SSO applications (data/apps.xml)
 * ---------------------------------------------------------------------- */

/**
 * Read the application list shown on the SSO portal.
 * @param string $search Optional keyword filter.
 * @return array List of SimpleXMLElement <app> nodes.
 */
function get_apps($search = '')
{
    $xml = load_xml(APPS_FILE);
    if (!$xml) {
        return [];
    }
    $search = trim((string)$search);
    $apps = [];
    foreach ($xml->app as $app) {
        if ($search !== '') {
            $haystack = (string)$app->name . ' ' . (string)$app->category . ' ' . (string)$app->description;
            if (stripos($haystack, $search) === false) {
                continue;
            }
        }
        $apps[] = $app;
    }
    return $apps;
}

/* -------------------------------------------------------------------------
 * Courses (data/courses.xml)
 * ---------------------------------------------------------------------- */

/**
 * Read courses with optional term, keyword and status filters.
 * @param string $term   Term name or '' for all.
 * @param string $search Keyword for code/title.
 * @param string $filter 'all', 'open' or 'instructor'.
 * @return array List of SimpleXMLElement <course> nodes.
 */
function get_courses($term = '', $search = '', $filter = 'all')
{
    $xml = load_xml(COURSES_FILE);
    if (!$xml) {
        return [];
    }
    $term = trim((string)$term);
    $search = trim((string)$search);
    $courses = [];
    foreach ($xml->course as $course) {
        if ($term !== '' && (string)$course->term !== $term) {
            continue;
        }
        if ($search !== '') {
            $haystack = (string)$course->code . ' ' . (string)$course->title;
            if (stripos($haystack, $search) === false) {
                continue;
            }
        }
        if ($filter === 'open' && (string)$course->open !== '1') {
            continue;
        }
        if ($filter === 'instructor' && (string)$course->teachers === '') {
            continue;
        }
        $courses[] = $course;
    }
    return $courses;
}

/**
 * Return all term names in the order they appear in courses.xml.
 * @return array
 */
function get_terms()
{
    $xml = load_xml(COURSES_FILE);
    $terms = [];
    if ($xml) {
        foreach ($xml->course as $course) {
            $term = (string)$course->term;
            if (!in_array($term, $terms, true)) {
                $terms[] = $term;
            }
        }
    }
    return $terms;
}

/**
 * Read a single course by id.
 * @param string|int $id Course id.
 * @return SimpleXMLElement|null
 */
function get_course($id)
{
    $xml = load_xml(COURSES_FILE);
    if ($xml) {
        foreach ($xml->course as $course) {
            if ((string)$course['id'] === (string)$id) {
                return $course;
            }
        }
    }
    return null;
}

/* -------------------------------------------------------------------------
 * Activities / assignments (data/activities.xml)
 * ---------------------------------------------------------------------- */

/**
 * Read activities for the Blackboard schedule list.
 * @param string $filter 'all', 'overdue' or 'course:<id>'.
 * @return array List of SimpleXMLElement <item> nodes.
 */
function get_activities($filter = 'all')
{
    $xml = load_xml(ACTIVITIES_FILE);
    if (!$xml) {
        return [];
    }
    $items = [];
    foreach ($xml->item as $item) {
        if ((string)$item['schedule'] !== '1') {
            continue;
        }
        if ($filter === 'overdue' && !activity_is_overdue($item)) {
            continue;
        }
        if (strpos($filter, 'course:') === 0
            && (string)$item['course_id'] !== substr($filter, 7)) {
            continue;
        }
        $items[] = $item;
    }
    return $items;
}

/**
 * Read one activity by id (also used for the item detail page).
 * @param string|int $id Item id.
 * @return SimpleXMLElement|null
 */
function get_activity($id)
{
    $xml = load_xml(ACTIVITIES_FILE);
    if ($xml) {
        foreach ($xml->item as $item) {
            if ((string)$item['id'] === (string)$id) {
                return $item;
            }
        }
    }
    return null;
}

/**
 * Is an activity due date already in the past?
 * @param SimpleXMLElement $item Activity node.
 * @return bool
 */
function activity_is_overdue($item)
{
    $due = strtotime((string)$item->due);
    return $due !== false && $due < time();
}

/**
 * Build the "待辦事宜" rail data (overdue / today / next 7 days), read from
 * data/activities.xml so the rail always matches the schedule list.
 * @return array ['overdue'=>[], 'today'=>[], 'soon'=>[]]
 */
function get_due_groups()
{
    $groups = ['overdue' => [], 'today' => [], 'soon' => []];
    $xml = load_xml(ACTIVITIES_FILE);
    if (!$xml) {
        return $groups;
    }
    $now = time();
    $todayEnd = strtotime(date('Y-m-d') . ' 23:59:59');
    foreach ($xml->item as $item) {
        $due = strtotime((string)$item->due);
        if ($due === false) {
            continue;
        }
        if ($due < $now) {
            $groups['overdue'][] = $item;
        } elseif ($due <= $todayEnd + 1) {
            $groups['today'][] = $item;
        } elseif ($due <= $now + 7 * 86400) {
            $groups['soon'][] = $item;
        }
    }
    // Most recent overdue first; nearest upcoming first.
    usort($groups['overdue'], function ($a, $b) {
        $compare = strtotime((string)$b->due) <=> strtotime((string)$a->due);
        // Same due date: the later XML row (higher id) is listed first, which
        // matches the Blackboard rail order in the reference screenshots.
        return $compare !== 0 ? $compare : ((int)$b['id'] <=> (int)$a['id']);
    });
    usort($groups['soon'], function ($a, $b) {
        return strtotime((string)$a->due) <=> strtotime((string)$b->due);
    });
    return $groups;
}

/**
 * Split a due date into the two small badge lines used by the rail.
 * @param string $due Due date string.
 * @return array [month label, day]
 */
function due_badge($due)
{
    $time = strtotime($due);
    if ($time === false) {
        return ['--', '--'];
    }
    return [(int)date('n', $time) . '月', date('j', $time)];
}

/**
 * Format a due date the way the "待辦事宜" rail shows it,
 * e.g. "週三 · 26/12/2 · 23:59".
 * @param string $due Due date string.
 * @return string
 */
function due_rail_text($due)
{
    $time = strtotime($due);
    if ($time === false) {
        return '';
    }
    $weekdays = ['日', '一', '二', '三', '四', '五', '六'];
    return '週' . $weekdays[(int)date('w', $time)]
        . ' · ' . date('y/n/j', $time)
        . ' · ' . date('H:i', $time);
}

/**
 * List the courses that actually have schedule items, so the activities filter
 * only offers useful options.
 * @return array [course_id => ['code'=>..., 'title'=>...]]
 */
function get_schedule_courses()
{
    $xml = load_xml(ACTIVITIES_FILE);
    $courses = [];
    if ($xml) {
        foreach ($xml->item as $item) {
            if ((string)$item['schedule'] !== '1') {
                continue;
            }
            $id = (string)$item['course_id'];
            if (!isset($courses[$id])) {
                $courses[$id] = [
                    'code' => (string)$item->course_code,
                    'title' => (string)$item->course_title,
                ];
            }
        }
    }
    return $courses;
}

/* -------------------------------------------------------------------------
 * Course content (data/content.xml)
 * ---------------------------------------------------------------------- */

/**
 * Read the content items of one course.
 * @param string|int $courseId Course id.
 * @return array List of SimpleXMLElement <item> nodes.
 */
function get_course_content($courseId)
{
    $xml = load_xml(CONTENT_FILE);
    $items = [];
    if ($xml) {
        foreach ($xml->item as $item) {
            if ((string)$item['course'] === (string)$courseId) {
                $items[] = $item;
            }
        }
    }
    return $items;
}

/* -------------------------------------------------------------------------
 * FAQ (data/faq.xml)
 * ---------------------------------------------------------------------- */

/**
 * Read all FAQ entries.
 * @return array List of SimpleXMLElement <faq> nodes.
 */
function get_faqs()
{
    $xml = load_xml(FAQ_FILE);
    $items = [];
    if ($xml) {
        foreach ($xml->faq as $faq) {
            $items[] = $faq;
        }
    }
    return $items;
}

/* -------------------------------------------------------------------------
 * Contact messages (data/messages.xml)
 * ---------------------------------------------------------------------- */

/**
 * Append a contact-form message to data/messages.xml.
 * @param string $name    Sender name.
 * @param string $email   Sender email.
 * @param string $subject Subject.
 * @param string $message Body.
 * @return bool
 */
function add_message($name, $email, $subject, $message)
{
    $dom = open_xml_for_write(MESSAGES_FILE, 'messages');
    $root = $dom->documentElement;

    $maxId = 0;
    foreach ($dom->getElementsByTagName('message') as $node) {
        $maxId = max($maxId, (int)$node->getAttribute('id'));
    }

    $node = $dom->createElement('message');
    $node->setAttribute('id', (string)($maxId + 1));
    append_text($dom, $node, 'name', $name);
    append_text($dom, $node, 'email', $email);
    append_text($dom, $node, 'subject', $subject);
    append_text($dom, $node, 'message', $message);
    append_text($dom, $node, 'date', date('Y-m-d H:i'));
    $root->appendChild($node);

    return save_xml($dom, MESSAGES_FILE);
}

/* -------------------------------------------------------------------------
 * Forgot-password verification
 * ---------------------------------------------------------------------- */

/**
 * Generate a random six-digit verification code.
 * @return string
 */
function generate_verification_code()
{
    return str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/* -------------------------------------------------------------------------
 * View helpers
 * ---------------------------------------------------------------------- */

/**
 * Two-letter initials for the round avatar in the SSO top bar.
 * @param string $name Display name.
 * @return string
 */
function initials($name)
{
    $parts = preg_split('/\s+/', trim((string)$name));
    $first = mb_substr($parts[0] ?? '', 0, 1);
    $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
    return mb_strtoupper($first . $last);
}
