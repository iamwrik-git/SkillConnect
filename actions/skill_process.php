<?php
/**
 * actions/skill_process.php - Handles adding and removing skills for user profile
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db_connect.php';

requireLogin();
$user_id = getCurrentUserId();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../profile.php?tab=skills");
    exit();
}

if (!csrfValid($_POST['csrf_token'] ?? null)) {
    skillConnectErrorResponse(403, 'Your request could not be verified. Refresh the page and try again.');
    exit;
}

$action = $_POST['action'] ?? '';
$skill_id = filter_input(INPUT_POST, 'skill_id', FILTER_VALIDATE_INT);
$return_to = $_POST['return_to'] ?? '../profile.php?tab=skills';
if (!is_string($return_to) || !str_starts_with($return_to, '../')) {
    $return_to = '../profile.php?tab=skills';
}

if ($action === 'add_skill') {
    if (!$skill_id || $skill_id <= 0) {
        $_SESSION['error'] = "Invalid skill selected.";
        header("Location: " . $return_to);
        exit();
    }

    try {
        $checkstmt = $pdo->prepare("SELECT 1 FROM skills WHERE skill_id = ?");
        $checkstmt->execute([$skill_id]);
        if (!$checkstmt->fetch()) {
            $_SESSION['error'] = "Skill not found.";
            header("Location: " . $return_to);
            exit();
        }

        $countstmt = $pdo->prepare("SELECT COUNT(*) FROM user_skills WHERE user_id = ?");
        $countstmt->execute([$user_id]);
        $current_skill_count = (int) $countstmt->fetchColumn();

        if ($current_skill_count >= 3) {
            $_SESSION['error'] = "You can add a maximum of three skills.";
            header("Location: " . $return_to);
            exit();
        }

        $duplicatestmt = $pdo->prepare("SELECT 1 FROM user_skills WHERE user_id = ? AND skill_id = ?");
        $duplicatestmt->execute([$user_id, $skill_id]);
        if ($duplicatestmt->fetch()) {
            $_SESSION['error'] = "This skill is already added.";
            header("Location: " . $return_to);
            exit();
        }

        $insertstmt = $pdo->prepare("INSERT INTO user_skills (user_id, skill_id) VALUES (?, ?)");
        $insertstmt->execute([$user_id, $skill_id]);
        $_SESSION['success'] = "Skill added successfully.";
    } catch (PDOException $pe) {
        error_log("Database Error (Add Skill): " . $pe->getMessage());
        $_SESSION['error'] = "An unexpected error occurred while adding the skill.";
    }
    header("Location: " . $return_to);
    exit();
} elseif ($action === 'remove_skill') {
    if (!$skill_id || $skill_id <= 0) {
        $_SESSION['error'] = "Invalid skill selected.";
        header("Location: " . $return_to);
        exit();
    }

    try {
        $deletestmt = $pdo->prepare("DELETE FROM user_skills WHERE user_id = ? AND skill_id = ?");
        $deletestmt->execute([$user_id, $skill_id]);

        if ($deletestmt->rowCount() > 0) {
            $_SESSION['success'] = "Skill removed successfully.";
        } else {
            $_SESSION['error'] = "Skill not found in your profile.";
        }
    } catch (PDOException $pe) {
        error_log("Database Error (Remove Skill): " . $pe->getMessage());
        $_SESSION['error'] = "An unexpected error occurred while removing the skill.";
    }
    header("Location: " . $return_to);
    exit();
} else {
    header("Location: " . $return_to);
    exit();
}
