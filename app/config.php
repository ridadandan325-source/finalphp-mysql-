<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'hthae_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', 'http://localhost/hthaeStore/public');
define('SITE_NAME', 'HTHAE Store');

define('CART_SESSION_KEY', 'cart_items');

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// وضع التطوير - ضع false في الإنتاج
define('DEBUG', true);

