<?php
$pdo = require __DIR__ . '/config/database.php';
require __DIR__ . '/partials.php';

$featured = $pdo->query('SELECT articles.*, categories.name as category_name, categories.slug as category_slug FROM articles JOIN categories ON categories.id = articles.category_id ORDER BY created_at DESC LIMIT 3')->fetchAll(PDO::FETCH_ASSOC);
$latest = $pdo->query('SELECT articles.*, categories.name as category_name, categories.slug as category_slug FROM articles JOIN categories ON categories.id = articles.category_id ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query('SELECT * FROM categories')->fetchAll(PDO::FETCH_ASSOC);

render_header('Home');
?>

<main class="max-w-6xl mx-auto px-6">
    <section class="pt-14 pb-10 grid lg:grid-cols-2 gap-10 items-center fade-up">
        <div>
            <span class="badge uppercase tracking-widest">Featured Story</span>
            <h1 class="text-4xl md:text-5xl font-semibold mt-5 mb-6">Designing calm in a fast world</h1>
            <p class="text-lg text-neutral-600 mb-6">Curated perspectives on technology, culture, and modern living. Discover the latest narratives shaping creative industries.</p>
            <div class="flex items-center gap-4">
                <a href="/web-magazine/articles/view.php?slug=<?= $featured[0]['slug'] ?? '' ?>" class="button-primary">Read the feature</a>
                <span class="text-sm text-neutral-500">Updated weekly</span>
            </div>
        </div>
        <div class="mag-card rounded-3xl overflow-hidden">
            <img src="<?= $featured[0]['image'] ?? '/web-magazine/assets/img/feature-1.svg' ?>" alt="Feature" class="w-full h-full object-cover" data-lightbox>
        </div>
    </section>

    <section class="py-12 fade-up">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">Featured Carousel</h2>
            <div class="flex gap-2">
                <span class="tag-pill">Curated</span>
                <span class="tag-pill">Editors' picks</span>
            </div>
        </div>
        <div class="relative">
            <?php foreach ($featured as $index => $item): ?>
                <div class="carousel-slide grid md:grid-cols-2 gap-8 items-center bg-white rounded-3xl p-8 border border-neutral-200 <?= $index === 0 ? 'active' : '' ?>">
                    <div>
                        <p class="text-sm uppercase tracking-widest text-neutral-500 mb-2"><?= htmlspecialchars($item['category_name']) ?></p>
                        <h3 class="text-2xl font-semibold mb-4"><?= htmlspecialchars($item['title']) ?></h3>
                        <p class="text-neutral-600 mb-6"><?= htmlspecialchars($item['excerpt']) ?></p>
                        <a href="/web-magazine/articles/view.php?slug=<?= $item['slug'] ?>" class="button-primary">Read more</a>
                    </div>
                    <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="rounded-3xl w-full" data-lightbox>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="py-12 fade-up">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-semibold">Latest Posts</h2>
                <p class="text-sm text-neutral-500">Fresh perspectives across every category.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button class="badge" data-filter="all">All</button>
                <?php foreach ($categories as $category): ?>
                    <button class="badge" data-filter="<?= $category['slug'] ?>"><?= htmlspecialchars($category['name']) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($latest as $article): ?>
                <article class="mag-card rounded-3xl overflow-hidden fade-up" data-category="<?= $article['category_slug'] ?>">
                    <img src="<?= $article['image'] ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="w-full h-48 object-cover" data-lightbox>
                    <div class="p-6">
                        <div class="flex items-center justify-between text-xs text-neutral-500 mb-3">
                            <span><?= htmlspecialchars($article['category_name']) ?></span>
                            <span><?= htmlspecialchars($article['created_at']) ?></span>
                        </div>
                        <h3 class="text-lg font-semibold mb-3"><?= htmlspecialchars($article['title']) ?></h3>
                        <p class="text-sm text-neutral-600 mb-4"><?= htmlspecialchars($article['excerpt']) ?></p>
                        <a href="/web-magazine/articles/view.php?slug=<?= $article['slug'] ?>" class="text-sm font-semibold text-neutral-900">Read article →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="py-12 fade-up">
        <h2 class="text-2xl font-semibold mb-6">Category Highlights</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <?php foreach ($categories as $category): ?>
                <div class="mag-card rounded-3xl p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-semibold mb-2"><?= htmlspecialchars($category['name']) ?></h3>
                        <p class="text-sm text-neutral-600">Explore the latest in <?= htmlspecialchars($category['name']) ?>.</p>
                    </div>
                    <a href="/web-magazine/articles/category.php?slug=<?= $category['slug'] ?>" class="button-primary">View</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php render_footer(); ?>
