<?php
$pdo = require __DIR__ . '/../config/database.php';
require __DIR__ . '/../partials.php';

$categories = $pdo->query('SELECT * FROM categories')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO articles (title, slug, excerpt, content, image, author, created_at, category_id) VALUES (:title, :slug, :excerpt, :content, :image, :author, :created_at, :category_id)');
    $stmt->execute([
        'title' => $_POST['title'],
        'slug' => $_POST['slug'],
        'excerpt' => $_POST['excerpt'],
        'content' => $_POST['content'],
        'image' => $_POST['image'],
        'author' => $_POST['author'],
        'created_at' => $_POST['created_at'],
        'category_id' => $_POST['category_id'],
    ]);
    header('Location: /web-magazine/admin/index.php');
    exit;
}

render_header('Create Article');
?>

<main class="max-w-3xl mx-auto px-6 pt-12 pb-20">
    <section class="mag-card rounded-3xl p-8 fade-up">
        <h1 class="text-2xl font-semibold mb-6">Create Article</h1>
        <form method="POST" class="grid gap-4">
            <input class="input-field" name="title" placeholder="Title" required>
            <input class="input-field" name="slug" placeholder="Slug" required>
            <textarea class="input-field" name="excerpt" placeholder="Excerpt" rows="3" required></textarea>
            <textarea class="input-field" name="content" placeholder="Content" rows="6" required></textarea>
            <input class="input-field" name="image" placeholder="Image URL" value="/web-magazine/assets/img/feature-1.svg" required>
            <input class="input-field" name="author" placeholder="Author" required>
            <input class="input-field" name="created_at" placeholder="YYYY-MM-DD" required>
            <select class="input-field" name="category_id">
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="button-primary" type="submit">Publish</button>
        </form>
    </section>
</main>

<?php render_footer(); ?>
