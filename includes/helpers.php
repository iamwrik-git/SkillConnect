<?php
/**
 * Shared utility functions & security helpers for SkillConnect.
 */

require_once __DIR__ . '/session.php';

if (!function_exists('getSecurityQuestions')) {
    /**
     * Returns the list of standard security questions.
     */
    function getSecurityQuestions(): array
    {
        return [
            'school'   => 'What was the name of your first school?',
            'pet'      => 'What was the name of your first pet?',
            'nickname' => 'What was your childhood nickname?',
            'city'     => 'In what city were you born?'
        ];
    }
}

if (!function_exists('isRecoveryConfigured')) {
    /**
     * Checks if a user has configured a valid security question and hashed answer.
     */
    function isRecoveryConfigured(?array $user): bool
    {
        if (!$user) {
            return false;
        }
        $question = (string)($user['security_question'] ?? '');
        $answerHash = (string)($user['security_answer_hash'] ?? '');
        if ($question === '' || !array_key_exists($question, getSecurityQuestions()) || $answerHash === '') {
            return false;
        }
        $info = password_get_info($answerHash);
        return !empty($info['algo']);
    }
}

if (!function_exists('isRecoveryFlowActive')) {
    /**
     * Validates that an active, non-expired recovery session is in progress.
     */
    function isRecoveryFlowActive(bool $requireVerified = false): bool
    {
        $flow = $_SESSION['password_recovery'] ?? null;
        if (
            !is_array($flow)
            || empty($flow['user_id'])
            || empty($flow['flow_id'])
            || empty($flow['expires_at'])
            || time() > (int)$flow['expires_at']
        ) {
            unset($_SESSION['password_recovery']);
            return false;
        }

        if ($requireVerified && empty($flow['verified'])) {
            return false;
        }

        return true;
    }
}

if (!function_exists('validatePasswordStrength')) {
    /**
     * Validates that a new password meets minimum security requirements.
     */
    function validatePasswordStrength(string $password): array
    {
        $errors = [];
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must include at least one uppercase letter.';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must include at least one number.';
        }
        return $errors;
    }
}

if (!function_exists('getProfilePhotoUrl')) {
    /**
     * Resolves the profile photo URL or generates a fallback avatar.
     * Automatically adjusts relative path if called from an admin or action script.
     */
    function getProfilePhotoUrl(?string $photo, ?string $name, int $size = 120): string
    {
        $nameStr = is_string($name) && trim($name) !== '' ? trim($name) : 'User';
        if (empty($photo) || $photo === 'default.jpg') {
            return "https://ui-avatars.com/api/?name=" . urlencode($nameStr) . "&background=eff6ff&color=2563eb&size=" . (int)$size . "&bold=true";
        }

        $safePhoto = basename((string)$photo);
        $scriptDir = str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '')));
        $prefix = in_array(basename($scriptDir), ['admin', 'actions'], true) ? '../' : '';

        return $prefix . 'assets/images/profile/' . rawurlencode($safePhoto);
    }
}
