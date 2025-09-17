<?php
// Load env
function env($key, $default = null) {
    static $env = null;
    if ($env === null) {
        $env = [];
        if (file_exists(__DIR__.'/.env')) {
            foreach (file(__DIR__.'/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                if (str_starts_with(trim($line), '#')) continue;
                [$k,$v] = array_map('trim', explode('=', $line, 2));
                $env[$k] = trim($v, '"');
            }
        }
    }
    return $env[$key] ?? $default;
}

define('APP_NAME', env('APP_NAME', 'SLB ABCD LELEANI 2 LATUHALAT'));
define('APP_DEBUG', env('APP_DEBUG', 'true') === 'true');

// DB config
define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'slb_abc_leleani2'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
