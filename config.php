<?php
// Update these values from your InfinityFree MySQL Details page.
define('DB_HOST', 'YOUR_MYSQL_HOST');
define('DB_NAME', 'YOUR_DATABASE_NAME');
define('DB_USER', 'YOUR_DATABASE_USERNAME');
define('DB_PASS', 'YOUR_DATABASE_PASSWORD');

// Admin password hash. Generate one using: password_hash('your-new-password', PASSWORD_DEFAULT)
// Then paste the generated hash between the quotes below.
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', 'PASTE_PASSWORD_HASH_HERE');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
