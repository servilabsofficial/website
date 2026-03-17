<?php
$pdo = require __DIR__ . '/../config/database.php';
require __DIR__ . '/../partials.php';

$slug = $_GET['slug'] ?? '';
$categoryStmt = $pdo->prepare('SELECT * FROM categories WHERE slug = :slug');
$categoryStmt->execute(['slug' => $slug]);
$category = $categoryStmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header('Location: /web-magazine/index.php');
    exit;
}

$articlesStmt = $pdo->prepare('SELECT * FROM articles WHERE category_id = :id ORDER BY created_at DESC');
$articlesStmt->execute(['id' => $category['id']]);
$articles = $articlesStmt->fetchAll(PDO::FETCH_ASSOC);

render_header($category['name']);
?>

<main class="max-w-6xl mx-auto px-6 pt-12 pb-20">
    <section class="fade-up">
        <div class="flex items-center gap-3 text-xs text-neutral-500 mb-4">
            <span>Category</span>
            <span>•</span>
            <span><?= htmlspecialchars($category['name']) ?></span>
        </div>
        <h1 class="text-4xl font-semibold mb-2"><?= htmlspecialchars($category['name']) ?></h1>
        <p class="text-neutral-600 mb-10">Browse the latest stories in <?= htmlspecialchars($category['name']) ?>.</p>
    </section>

    <section class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 fade-up">
        <?php foreach ($articles as $article): ?>
            <article class="mag-card rounded-3xl overflow-hidden">
                <img src="<?= $article['image'] ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="w-full h-48 object-cover" data-lightbox>
                <div class="p-6">
                    <div class="flex items-center justify-between text-xs text-neutral-500 mb-3">
                        <span><?= htmlspecialchars($article['created_at']) ?></span>
                        <span><?= htmlspecialchars($category['name']) ?></span>
                    </div>
                    <h3 class="text-lg font-semibold mb-3"><?= htmlspecialchars($article['title']) ?></h3>
                    <p class="text-sm text-neutral-600 mb-4"><?= htmlspecialchars($article['excerpt']) ?></p>
                    <a href="/web-magazine/articles/view.php?slug=<?= $article['slug'] ?>" class="text-sm font-semibold text-neutral-900">Read article →</a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<?php render_footer(); ?>
