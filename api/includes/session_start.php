<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400, // 24 часа
        'cookie_httponly' => true,
        'cookie_secure' => false // false для localhost
        // 'cookie_samesite' => 'Lax'
    ]);
}