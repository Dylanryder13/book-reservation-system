<?php
/**
 * config.php (no secrets)
 *
 * Copy config.example.php to config.local.php and fill in your local DB credentials.
 * Never commit config.local.php.
 */
$local = __DIR__ . '/config.local.php';
$example = __DIR__ . '/config.example.php';

if (file_exists($local)) {
    require_once $local;
} else {
    http_response_code(500);
    die('Missing config.local.php. Copy config.example.php to config.local.php and update credentials.');
}

// pagination (override in config.local.php if desired)
if (!defined('PAGE_SIZE')) define('PAGE_SIZE', 5);

// sessions
if (!defined('SESSION_NAME')) define('SESSION_NAME', 'libraryapp_sess');
session_name(SESSION_NAME);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
