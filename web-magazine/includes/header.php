<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

// Get categories for navigation
$pdo = db();
$navCategories = $pdo->query('SELECT * FROM categories ORDER BY name LIMIT 6')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' . APP_NAME : APP_NAME . ' — ' . APP_TAGLINE ?></title>
    <meta name="description" content="<?= isset($pageDescription) ? htmlspecialchars($pageDescription) : APP_TAGLINE ?>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/styles.css">
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="top-bar-inner">
        <span class="top-bar-date"><?= date('l, F j, Y') ?></span>
        <div class="top-bar-social">
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<header class="site-header" id="site-header">
    <div class="header-inner">
        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="header-nav nav-left" id="leftNav">
            <ul>
                <?php foreach (array_slice($navCategories, 0, 3) as $cat): ?>
                <li><a href="<?= APP_URL ?>/articles/category.php?slug=<?= urlencode($cat['slug']) ?>"
                       style="--cat-color: <?= htmlspecialchars($cat['color']) ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <a href="<?= APP_URL ?>" class="site-logo">
            <span class="logo-text"><?= APP_NAME ?></span>
            <span class="logo-divider">·</span>
            <span class="logo-tagline">magazine</span>
        </a>

        <nav class="header-nav nav-right" id="rightNav">
            <ul>
                <?php foreach (array_slice($navCategories, 3, 3) as $cat): ?>
                <li><a href="<?= APP_URL ?>/articles/category.php?slug=<?= urlencode($cat['slug']) ?>"
                       style="--cat-color: <?= htmlspecialchars($cat['color']) ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <button class="search-toggle" id="searchToggle" aria-label="Search">
            <i class="fas fa-search"></i>
        </button>
    </div>

    <!-- Search Overlay -->
    <div class="search-overlay" id="searchOverlay">
        <div class="search-overlay-inner">
            <form action="<?= APP_URL ?>/search.php" method="GET" class="search-form-large">
                <input type="text" name="q" placeholder="Search articles, topics, authors…"
                       id="searchInput" autocomplete="off">
                <button type="submit"><i class="fas fa-arrow-right"></i></button>
            </form>
            <button class="search-close" id="searchClose" aria-label="Close search">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Nav Drawer -->
<div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-inner">
        <div class="mobile-nav-logo"><?= APP_NAME ?></div>
        <ul class="mobile-nav-links">
            <li><a href="<?= APP_URL ?>"><i class="fas fa-home"></i> Home</a></li>
            <?php foreach ($navCategories as $cat): ?>
            <li><a href="<?= APP_URL ?>/articles/category.php?slug=<?= urlencode($cat['slug']) ?>">
                <i class="<?= htmlspecialchars($cat['icon']) ?>"></i> <?= htmlspecialchars($cat['name']) ?>
            </a></li>
            <?php endforeach; ?>
            <li><a href="<?= APP_URL ?>/about.php"><i class="fas fa-info-circle"></i> About</a></li>
            <li><a href="<?= APP_URL ?>/contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
        </ul>
        <div class="mobile-nav-social">
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook"></i></a>
        </div>
    </div>
</div>
<div class="mobile-overlay" id="mobileOverlay"></div>
