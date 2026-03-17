<?php
// Application Configuration
define('APP_NAME', 'The Pulse');
define('APP_TAGLINE', 'Curated stories for the modern mind');
define('APP_URL', 'http://localhost:8000');
define('APP_VERSION', '1.0.0');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('ASSETS_PATH', APP_URL . '/assets');
define('IMG_PATH', APP_URL . '/assets/img');

// Admin credentials (in production, use DB with hashed passwords)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// Pagination
define('ARTICLES_PER_PAGE', 9);
define('FEATURED_LIMIT', 5);

// Session
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
