<?php
// Optional local/hosting override file (ignored by Git for security).
$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    require_once $localConfig;
}

// Support single connection URL (e.g. MYSQL_URL or DATABASE_URL on Railway/Render/Aiven).
$dbUrl = getenv('MYSQL_URL') ?: (getenv('DATABASE_URL') ?: '');
if ($dbUrl !== '' && strpos($dbUrl, 'mysql://') === 0) {
    $parts = parse_url($dbUrl);
    if ($parts !== false) {
        if (!defined('DB_HOST') && !empty($parts['host'])) {
            define('DB_HOST', $parts['host']);
        }
        if (!defined('DB_PORT') && !empty($parts['port'])) {
            define('DB_PORT', (string)$parts['port']);
        }
        if (!defined('DB_USER') && isset($parts['user'])) {
            define('DB_USER', urldecode($parts['user']));
        }
        if (!defined('DB_PASS') && isset($parts['pass'])) {
            define('DB_PASS', urldecode($parts['pass']));
        }
        if (!defined('DB_NAME') && !empty($parts['path'])) {
            define('DB_NAME', ltrim($parts['path'], '/'));
        }
    }
}

// Resolve DB credentials: config.local.php -> URI -> Env Vars -> XAMPP defaults.
if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: 'localhost'));
}
if (!defined('DB_PORT')) {
    define('DB_PORT', getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: '3306'));
}
if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: 'root'));
}
if (!defined('DB_PASS')) {
    $envPass = getenv('DB_PASS');
    if ($envPass === false) {
        $envPass = getenv('MYSQLPASSWORD');
    }
    define('DB_PASS', $envPass !== false ? $envPass : '');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: 'carrental'));
}

// Establish database connection.
try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdoOptions = array(
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    );
    if (getenv('DB_SSL') === 'true') {
        $caPath = getenv('DB_SSL_CA') ?: '/etc/ssl/certs/ca-certificates.crt';
        if (is_file($caPath)) {
            $pdoOptions[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
        }
        $pdoOptions[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }
    $dbh = new PDO($dsn, DB_USER, DB_PASS, $pdoOptions);
} catch (PDOException $e) {
    exit("Database Connection Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

require_once __DIR__ . '/helpers.php';
ensureRydeSchema($dbh);
