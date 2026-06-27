<?php
declare(strict_types=1);

// Adjust this to match your XAMPP path (folder name under htdocs)
// Example: http://localhost/profil-siswa/public
define('BASE_URL', (function (): string {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    // Change \/profil-siswa\/public if your folder name differs
    $basePath = '/profil-siswa/public';
    return $protocol . '://' . $host . $basePath;
})());

// Database credentials
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'profil_siswa');
define('DB_USER', 'root');
define('DB_PASS', '');


