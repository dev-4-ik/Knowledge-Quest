<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Configuration File
 */

// Application Settings
define('APP_NAME', 'رحلة العلم - The Knowledge Quest');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/knowledge-quest');

// Session Settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Africa/Algiers');

// Game Settings
define('DEFAULT_TIME_LIMIT', 15);
define('DEFAULT_POINTS', 10);
define('CORRECT_ANSWER_POINTS', 10);
define('FAST_ANSWER_BONUS', 5);
define('WRONG_ANSWER_PENALTY', 5);
define('QUESTIONS_PER_LEVEL', 5);

// Upload Settings
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);
define('UPLOAD_PATH', 'assets/images/');
