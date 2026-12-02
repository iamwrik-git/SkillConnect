<?php
/**
 * actions/profile_update.php - Handles user profile edits and photo uploads
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();
$user_id = getCurrentUserId();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($_POST['action'] ?? null) || $_POST['action'] !== 'update_profile') {
    header("Location: ../edit_profile.php");
    exit();
}

if (!csrfValid($_POST['csrf_token'] ?? null)) {
    skillConnectErrorResponse(403, 'Your request could not be verified. Refresh the page and try again.');
    exit;
}

$nameInput = $_POST['name'] ?? '';
$bioInput = $_POST['bio'] ?? '';
$expInput = $_POST['exp_level'] ?? null;
$name = is_string($nameInput) ? trim($nameInput) : '';
$bio = is_string($bioInput) ? trim($bioInput) : '';
$exp_level = is_string($expInput) ? $expInput : null;

if ($exp_level === '') {
    $exp_level = null;
}

if (empty($name) || strlen($name) > 100) {
    $_SESSION['error'] = 'Name is required and must not exceed 100 characters';
    header("Location: ../edit_profile.php");
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT name, role, profile_photo FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $_SESSION['error'] = "User record not found.";
        header("Location: ../edit_profile.php");
        exit();
    }
    $current_photo = $user['profile_photo'] ?? 'default.jpg';
    $user_role = $user['role'] ?? ($_SESSION['role'] ?? 'trainee');
} catch (PDOException $e) {
    error_log("Database Error (Fetch User): " . $e->getMessage());
    $_SESSION['error'] = "We could not update your profile right now. Please try again later.";
    header("Location: ../edit_profile.php");
    exit();
}

// Experience level: validated only for trainers; null for trainees
if ($user_role === 'trainee') {
    $exp_level = null;
} else {
    $allowed_exp_levels = ['Beginner', 'Intermediate', 'Expert'];
    if ($exp_level !== null && !in_array($exp_level, $allowed_exp_levels, true)) {
        $_SESSION['error'] = "Invalid experience level selected.";
        header("Location: ../edit_profile.php");
        exit();
    }
}

$new_photo_filename = null;
$upload_dir = __DIR__ . '/../assets/images/profile/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['profile_photo'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = "An error occurred during file upload. Please try again.";
        header("Location: ../edit_profile.php");
        exit();
    }

    if (!isset($file['tmp_name'], $file['size']) || !is_uploaded_file($file['tmp_name']) || !is_int($file['size']) || $file['size'] > 2097152) {
        $_SESSION['error'] = "Profile photo must be 2MB or smaller.";
        header("Location: ../edit_profile.php");
        exit();
    }

    $image_info = getimagesize($file['tmp_name']);
    if ($image_info === false) {
        $_SESSION['error'] = "The uploaded file is not a valid image.";
        header("Location: ../edit_profile.php");
        exit();
    }

    $allowed_mime_types = ['image/jpeg', 'image/png', 'image/webp'];
    $dimensions = [$image_info[0] ?? 0, $image_info[1] ?? 0];
    if ($dimensions[0] < 1 || $dimensions[1] < 1 || $dimensions[0] > 5000 || $dimensions[1] > 5000 || ($dimensions[0] * $dimensions[1]) > 20000000) {
        $_SESSION['error'] = 'Image dimensions are too large. Please choose a smaller image.';
        header('Location: ../edit_profile.php');
        exit();
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $detectedMime = $finfo->file($file['tmp_name']);
    if (!in_array($image_info['mime'], $allowed_mime_types, true) || !in_array($detectedMime, $allowed_mime_types, true) || $detectedMime !== $image_info['mime']) {
        $_SESSION['error'] = "Only JPG, PNG, and WEBP image formats are allowed.";
        header("Location: ../edit_profile.php");
        exit();
    }

    $extension = 'jpg';
    if ($image_info['mime'] === 'image/png') $extension = 'png';
    if ($image_info['mime'] === 'image/webp') $extension = 'webp';

    $new_photo_filename = uniqid('user_' . $user_id . '_', true) . '.' . $extension;
    $destination = $upload_dir . $new_photo_filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $_SESSION['error'] = "Failed to save the uploaded image to the server.";
        header("Location: ../edit_profile.php");
        exit();
    }
}

$final_photo = $new_photo_filename ?: $current_photo;

try {
    $updatestmt = $pdo->prepare("UPDATE users SET name = ?, bio = ?, exp_level = ?, profile_photo = ? WHERE user_id = ?");
    $updatestmt->execute([$name, $bio, $exp_level, $final_photo, $user_id]);

    if ($new_photo_filename && $current_photo !== 'default.jpg') {
        $old_photo_path = $upload_dir . $current_photo;
        if (file_exists($old_photo_path) && is_file($old_photo_path)) {
            unlink($old_photo_path);
        }
    }

    $_SESSION['name'] = $name;
    $_SESSION['profile_photo'] = $final_photo;
    $_SESSION['role'] = $user['role'] ?? ($_SESSION['role'] ?? 'trainee');
    $_SESSION['success'] = "Profile updated successfully.";
} catch (PDOException $e) {
    error_log("Database error (Update Profile): " . $e->getMessage());

    if ($new_photo_filename) {
        $failed_upload_path = $upload_dir . $new_photo_filename;
        if (file_exists($failed_upload_path) && is_file($failed_upload_path)) {
            unlink($failed_upload_path);
        }
    }
    $_SESSION['error'] = "An unexpected error occurred while updating the profile.";
}

header("Location: ../profile.php");
exit();
