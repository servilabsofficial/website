<?php
$pdo = require __DIR__ . '/../config/database.php';
require __DIR__ . '/../partials.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare('SELECT articles.*, categories.name as category_name, categories.slug as category_slug FROM articles JOIN categories ON categories.id = articles.category_id WHERE articles.slug = :slug');
$stmt->execute(['slug' => $slug]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header('Location: /web-magazine/index.php');
    exit;
}

$comments = $pdo->prepare('SELECT * FROM comments WHERE article_id = :id ORDER BY created_at DESC');
$comments->execute(['id' => $article['id']]);
$comments = $comments->fetchAll(PDO::FETCH_ASSOC);

render_header($article['title']);
?>

<main class="max-w-5xl mx-auto px-6 pt-12 pb-20">
    <section class="fade-up">
        <div class="flex items-center gap-3 text-xs text-neutral-500 mb-4">
            <span><?= htmlspecialchars($article['category_name']) ?></span>
            <span>•</span>
            <span><?= htmlspecialchars($article['created_at']) ?></span>
        </div>
        <h1 class="text-4xl md:text-5xl font-semibold mb-4"><?= htmlspecialchars($article['title']) ?></h1>
        <p class="text-lg text-neutral-600 mb-8"><?= htmlspecialchars($article['excerpt']) ?></p>
        <img src="<?= $article['image'] ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="rounded-3xl w-full mb-8" data-lightbox>
        <div class="article-content text-base"><?= nl2br(htmlspecialchars($article['content'])) ?></div>
        <div class="mt-10 flex items-center gap-4">
            <img src="/web-magazine/assets/img/avatar.svg" alt="Avatar" class="w-16 h-16 rounded-full">
            <div>
                <p class="text-sm text-neutral-500">Written by</p>
                <p class="text-lg font-semibold"><?= htmlspecialchars($article['author']) ?></p>
            </div>
        </div>
        <div class="mt-8 flex gap-3 text-sm">
            <span class="badge">Share</span>
            <button class="badge">Twitter</button>
            <button class="badge">LinkedIn</button>
            <button class="badge">Copy Link</button>
        </div>
    </section>

    <section class="mt-14 fade-up">
        <h2 class="text-2xl font-semibold mb-4">Comments</h2>
        <?php if ($comments): ?>
            <div class="space-y-4">
                <?php foreach ($comments as $comment): ?>
                    <div class="mag-card rounded-2xl p-4">
                        <p class="text-sm text-neutral-600 mb-2"><?= htmlspecialchars($comment['body']) ?></p>
                        <div class="text-xs text-neutral-500">— <?= htmlspecialchars($comment['author']) ?> · <?= htmlspecialchars($comment['created_at']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-sm text-neutral-500">No comments yet.</p>
        <?php endif; ?>
    </section>
</main>

<?php render_footer(); ?>
