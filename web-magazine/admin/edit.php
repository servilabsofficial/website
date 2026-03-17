<?php
$pdo = require __DIR__ . '/../config/database.php';
require __DIR__ . '/../partials.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: /web-magazine/admin/index.php');
    exit;
}

$articleStmt = $pdo->prepare('SELECT * FROM articles WHERE id = :id');
$articleStmt->execute(['id' => $id]);
$article = $articleStmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header('Location: /web-magazine/admin/index.php');
    exit;
}

$categories = $pdo->query('SELECT * FROM categories')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE articles SET title = :title, slug = :slug, excerpt = :excerpt, content = :content, image = :image, author = :author, created_at = :created_at, category_id = :category_id WHERE id = :id');
    $stmt->execute([
        'title' => $_POST['title'],
        'slug' => $_POST['slug'],
        'excerpt' => $_POST['excerpt'],
        'content' => $_POST['content'],
        'image' => $_POST['image'],
        'author' => $_POST['author'],
        'created_at' => $_POST['created_at'],
        'category_id' => $_POST['category_id'],
        'id' => $id,
    ]);
    header('Location: /web-magazine/admin/index.php');
    exit;
}

render_header('Edit Article');
?>

<main class="max-w-3xl mx-auto px-6 pt-12 pb-20">
    <section class="mag-card rounded-3xl p-8 fade-up">
        <h1 class="text-2xl font-semibold mb-6">Edit Article</h1>
        <form method="POST" class="grid gap-4">
            <input class="input-field" name="title" value="<?= htmlspecialchars($article['title']) ?>" required>
            <input class="input-field" name="slug" value="<?= htmlspecialchars($article['slug']) ?>" required>
            <textarea class="input-field" name="excerpt" rows="3" required><?= htmlspecialchars($article['excerpt']) ?></textarea>
            <textarea class="input-field" name="content" rows="6" required><?= htmlspecialchars($article['content']) ?></textarea>
            <input class="input-field" name="image" value="<?= htmlspecialchars($article['image']) ?>" required>
            <input class="input-field" name="author" value="<?= htmlspecialchars($article['author']) ?>" required>
            <input class="input-field" name="created_at" value="<?= htmlspecialchars($article['created_at']) ?>" required>
            <select class="input-field" name="category_id">
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= $category['id'] == $article['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="button-primary" type="submit">Save Changes</button>
        </form>
    </section>
</main>

<?php render_footer(); ?>
