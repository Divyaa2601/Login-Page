
<?php

$localConfig = __DIR__ . '/config.local.php';

if (file_exists($localConfig)) {
    require_once $localConfig;
}

if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
}

if (!defined('DB_PORT')) {
    define('DB_PORT', (int)(getenv('DB_PORT') ?: 3306));
}

if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'signup_login_profile');
}

if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: '');
}

if (!defined('DB_PASSWORD')) {
    define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
}

if (!defined('MONGO_URI')) {
    define('MONGO_URI', getenv('MONGO_URI') ?: '');
}

if (!defined('MONGO_DATABASE')) {
    define('MONGO_DATABASE', getenv('MONGO_DATABASE') ?: 'signup_login_profile');
}

if (!defined('REDIS_HOST')) {
    define('REDIS_HOST', getenv('REDIS_HOST') ?: '127.0.0.1');
}

if (!defined('REDIS_PORT')) {
    define('REDIS_PORT', (int)(getenv('REDIS_PORT') ?: 6379));
}

if (!defined('REDIS_URL')) {
    define('REDIS_URL', getenv('REDIS_URL') ?: '');
}

if (!defined('TOKEN_EXPIRY')) {
    define('TOKEN_EXPIRY', 3600);
}
