<?php
// includes/header.php

if (!isset($page_title)) {
    $page_title = 'SkillConnect';
}

// Refresh the signed-in user's identity from the database on each authenticated page.
// This prevents the header avatar/name from becoming stale after login or profile updates.
if (isset($pdo, $_SESSION['user_id'])) {
    try {
        $identityStmt = $pdo->prepare(
            "SELECT name, role, profile_photo FROM users WHERE user_id = ? LIMIT 1"
        );
        $identityStmt->execute([(int) $_SESSION['user_id']]);
        $identity = $identityStmt->fetch(PDO::FETCH_ASSOC);

        if ($identity) {
            $_SESSION['name'] = $identity['name'] ?? ($_SESSION['name'] ?? 'User');
            $_SESSION['role'] = $identity['role'] ?? ($_SESSION['role'] ?? 'trainee');
            $_SESSION['profile_photo'] = $identity['profile_photo'] ?? 'default.jpg';
        }
    } catch (PDOException $e) {
        error_log('Header identity refresh failed: ' . $e->getMessage());
    }
}

// Get the role to conditionally render sidebar items
$user_role = $_SESSION['role'] ?? 'trainee';

// Get the current page filename to apply the active blue marker
$current_page = basename($_SERVER['PHP_SELF']);

// Use the project logo asset and refresh its URL when the file changes.
$logo_file = __DIR__ . '/../assets/images/skillconnect-logo.svg';
$logo_version = is_file($logo_file) ? filemtime($logo_file) : time();

// ==========================================
// FETCH SEARCH AUTO-COMPLETE SUGGESTIONS
// ==========================================
$search_suggestions = [];
if (isset($pdo)) {
    try {
        // Grab all skill names AND trainer names to populate the dropdown
        $sgStmt = $pdo->query("
            SELECT skill_name AS suggestion FROM skills
            UNION
            SELECT name AS suggestion FROM users WHERE role = 'trainer' AND (is_admin = 0 OR is_admin IS NULL) AND email NOT LIKE '%admin%'
        ");
        $search_suggestions = $sgStmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Search Suggestions Error: " . $e->getMessage());
    }
}

// Load up to three skills for the compact profile dropdown using the existing schema.
$nav_skills = [];
if (isset($pdo, $_SESSION['user_id'])) {
    try {
        $navSkillsStmt = $pdo->prepare("
            SELECT s.skill_name
            FROM user_skills us
            INNER JOIN skills s ON s.skill_id = us.skill_id
            WHERE us.user_id = ?
            ORDER BY s.skill_name ASC
            LIMIT 3
        ");
        $navSkillsStmt->execute([(int) $_SESSION['user_id']]);
        $nav_skills = $navSkillsStmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log('Header profile skills fetch failed: ' . $e->getMessage());
    }
}

// Notifications are stored separately from mentorship records.
$nav_notifications = [];
$nav_unread_notifications = 0;
$nav_unread_messages = 0;
if (isset($pdo, $_SESSION['user_id'])) {
    try {
        // Single combined query for both total unread and message unread counts
        $countsStmt = $pdo->prepare("
            SELECT 
                COUNT(*) AS total_unread,
                COALESCE(SUM(CASE WHEN notification_type = 'message' THEN 1 ELSE 0 END), 0) AS unread_messages
            FROM notifications 
            WHERE recipient_user_id = ? AND is_read = 0
        ");
        $countsStmt->execute([(int) $_SESSION['user_id']]);
        $counts = $countsStmt->fetch(PDO::FETCH_ASSOC);
        $nav_unread_notifications = (int) ($counts['total_unread'] ?? 0);
        $nav_unread_messages = (int) ($counts['unread_messages'] ?? 0);

        $notificationListStmt = $pdo->prepare("
            SELECT n.notification_id, n.sender_user_id, n.request_id, n.notification_type, n.message, n.is_read, n.created_at,
                   u.name AS sender_name
            FROM notifications n
            LEFT JOIN users u ON n.sender_user_id = u.user_id
            WHERE n.recipient_user_id = ?
            ORDER BY n.created_at DESC, n.notification_id DESC
            LIMIT 5
        ");
        $notificationListStmt->execute([(int) $_SESSION['user_id']]);
        $nav_notifications = $notificationListStmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('Header notifications fetch failed: ' . $e->getMessage());
    }
}

$notification_csrf = csrfToken('notification_csrf');
$notificationTimeLabel = static function ($createdAt): string {
    try {
        $created = new DateTime((string) $createdAt);
        $seconds = max(0, time() - $created->getTimestamp());
        if ($seconds < 60) return 'Just now';
        if ($seconds < 3600) return (int) floor($seconds / 60) . ' min ago';
        if ($seconds < 86400) return (int) floor($seconds / 3600) . ' hr ago';
        if ($seconds < 604800) {
            $days = (int) floor($seconds / 86400);
            return $days . ' day' . ($days === 1 ? '' : 's') . ' ago';
        }
        return $created->format('M j');
    } catch (Throwable $e) {
        return '';
    }
};

$nav_js_file = __DIR__ . '/../assets/js/nav.js';
$nav_js_version = is_file($nav_js_file) ? filemtime($nav_js_file) : 1;
$style_css_file = __DIR__ . '/../assets/css/style.css';
$style_css_version = is_file($style_css_file) ? filemtime($style_css_file) : 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/png" href="/SkillConnect/assets/images/favicon.png">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= (int) $style_css_version ?>">
    <script>
        // Immediately apply saved theme before first paint to prevent flash
        (function() {
            var theme = localStorage.getItem('skillconnect_user_theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('theme-dark');
            }
        })();
    </script>
    <script src="assets/js/nav.js?v=<?= (int) $nav_js_version ?>" defer></script>
</head>

<body>
    <script>
        if (localStorage.getItem('skillconnect_user_theme') === 'dark') {
            document.body.classList.add('theme-dark');
        }
    </script>
    <div class="app-layout">

        <!-- TOP NAVIGATION -->
        <?php require_once __DIR__ . '/partials/top_nav.php'; ?>

        <div class="app-body">

            <!-- SIDEBAR -->
            <?php require_once __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Mobile sidebar backdrop; main.js uses this to close the drawer. -->
            <button type="button" class="sidebar-backdrop" aria-label="Close navigation menu" tabindex="-1"></button>

            <!-- Shared logout confirmation modal -->
            <div class="confirm-modal-backdrop logout-confirm-backdrop" id="logout-confirm-modal" aria-hidden="true">
                <section class="confirm-modal-content logout-confirm-content" role="dialog" aria-modal="true" aria-labelledby="logout-confirm-title" aria-describedby="logout-confirm-message" tabindex="-1">
                    <div class="confirm-modal-icon confirm-danger logout-confirm-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 17l5-5-5-5"></path>
                            <path d="M15 12H3"></path>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
                        </svg>
                    </div>
                    <h2 class="confirm-modal-title" id="logout-confirm-title">Log out of SkillConnect?</h2>
                    <p class="confirm-modal-message" id="logout-confirm-message">Are you sure you want to log out? You will need to sign in again to access your account.</p>
                    <div class="confirm-modal-actions">
                        <button type="button" class="btn confirm-cancel" id="logout-cancel-btn">Stay logged in</button>
                        <form id="logout-action-form" method="POST" action="logout.php" style="display:inline; margin:0;">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="btn confirm-danger" id="logout-confirm-btn">Log out</button>
                        </form>
                    </div>
                </section>
            </div>

            <!-- MAIN CONTENT AREA -->
            <main class="main-content">
