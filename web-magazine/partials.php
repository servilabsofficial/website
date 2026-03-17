<?php
$config = require __DIR__ . '/config/app.php';

function render_header($title = '') {
    global $config;
    $pageTitle = $title ? $title . ' · ' . $config['site_name'] : $config['site_name'];
    echo "<!DOCTYPE html>\n";
    echo "<html lang=\"en\">\n";
    echo "<head>\n";
    echo "<meta charset=\"UTF-8\">\n";
    echo "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n";
    echo "<title>{$pageTitle}</title>\n";
    echo "<script src=\"https://cdn.tailwindcss.com\"></script>\n";
    echo "<link rel=\"stylesheet\" href=\"/web-magazine/assets/css/styles.css\">\n";
    echo "</head>\n";
    echo "<body>\n";
    echo "<header class=\"sticky top-0 z-50 nav-blur border-b border-neutral-200\">\n";
    echo "<div class=\"max-w-6xl mx-auto px-6 py-4 flex items-center justify-between\">\n";
    echo "<div class=\"flex items-center gap-4\">\n";
    echo "<a href=\"/web-magazine/index.php\" class=\"text-xl font-semibold tracking-wide\">{$config['site_name']}</a>\n";
    echo "<span class=\"hidden md:inline text-sm text-neutral-500\">{$config['tagline']}</span>\n";
    echo "</div>\n";
    echo "<nav class=\"hidden lg:flex items-center gap-6 text-sm\">\n";
    foreach ($config['nav_links'] as $link) {
        echo "<a href=\"{$link['href']}\" class=\"text-neutral-600 hover:text-neutral-900 transition\">{$link['label']}</a>\n";
    }
    echo "</nav>\n";
    echo "<div class=\"flex items-center gap-3\">\n";
    echo "<input type=\"text\" placeholder=\"Search articles...\" class=\"input-field hidden md:block\">\n";
    echo "<a href=\"/web-magazine/admin/index.php\" class=\"text-sm font-medium text-neutral-600 hover:text-neutral-900\">Admin</a>\n";
    echo "</div>\n";
    echo "</div>\n";
    echo "</header>\n";
}

function render_footer() {
    global $config;
    echo "<footer class=\"border-t border-neutral-200 mt-20\">\n";
    echo "<div class=\"max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-3 gap-10\">\n";
    echo "<div>\n";
    echo "<h3 class=\"text-lg font-semibold mb-3\">{$config['site_name']}</h3>\n";
    echo "<p class=\"text-sm text-neutral-500\">{$config['tagline']}</p>\n";
    echo "</div>\n";
    echo "<div>\n";
    echo "<h4 class=\"text-sm font-semibold mb-3\">Explore</h4>\n";
    echo "<div class=\"flex flex-col gap-2 text-sm\">\n";
    foreach ($config['nav_links'] as $link) {
        echo "<a class=\"footer-link\" href=\"{$link['href']}\">{$link['label']}</a>\n";
    }
    echo "</div>\n";
    echo "</div>\n";
    echo "<div>\n";
    echo "<h4 class=\"text-sm font-semibold mb-3\">Newsletter</h4>\n";
    echo "<p class=\"text-sm text-neutral-500 mb-4\">Weekly stories, curated with care.</p>\n";
    echo "<div class=\"flex gap-2\">\n";
    echo "<input type=\"email\" placeholder=\"Email address\" class=\"input-field\">\n";
    echo "<button class=\"button-primary\">Subscribe</button>\n";
    echo "</div>\n";
    echo "<div class=\"flex gap-3 mt-6 text-sm\">\n";
    foreach ($config['social_links'] as $link) {
        echo "<a class=\"footer-link\" href=\"{$link['href']}\" target=\"_blank\">{$link['label']}</a>\n";
    }
    echo "</div>\n";
    echo "</div>\n";
    echo "</div>\n";
    echo "<div class=\"border-t border-neutral-200 py-6 text-center text-xs text-neutral-500\">© 2026 {$config['site_name']} Studio. All rights reserved.</div>\n";
    echo "</footer>\n";
    echo "<div class=\"lightbox\"><img src=\"\" alt=\"Expanded view\"></div>\n";
    echo "<script src=\"/web-magazine/assets/js/main.js\"></script>\n";
    echo "</body>\n</html>\n";
}
