<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'rhodium_cms');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Absolute path to the original rhodium site (for symlink targets)
define('RHODIUM_SITE_PATH', dirname(__DIR__) . '/rhodium');

// Where uploaded images are stored (under public/ so they're web-accessible)
define('UPLOADS_DIR', __DIR__ . '/public/uploads');

// Default admin credentials (used only by install.php)
define('DEFAULT_ADMIN_USER', 'admin');
define('DEFAULT_ADMIN_PASS', 'rhodium2025');
