<?php
$pdo = require __DIR__ . '/../config/database.php';
require __DIR__ . '/../partials.php';

if (isset($_GET['delete'])) {
    $deleteStmt = $pdo->prepare('DELETE FROM articles WHERE id = :id');
    $deleteStmt->execute(['id' => $_GET['delete']]);
    header('Location: /web-magazine/admin/index.php');
    exit;
}

$articles = $pdo->query('SELECT articles.*, categories.name as category_name FROM articles JOIN categories ON categories.id = articles.category_id ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);

render_header('Admin');
?>

<main class="max-w-6xl mx-auto px-6 pt-12 pb-20">
    <section class="fade-up">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-semibold mb-1">Admin Dashboard</h1>
                <p class="text-sm text-neutral-500">Manage magazine content and featured stories.</p>
            </div>
            <a href="/web-magazine/admin/create.php" class="button-primary">New Article</a>
        </div>
        <div class="overflow-hidden border border-neutral-200 rounded-2xl bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-neutral-50">
                    <tr>
                        <th class="text-left p-4">Title</th>
                        <th class="text-left p-4">Category</th>
                        <th class="text-left p-4">Date</th>
                        <th class="text-right p-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr class="border-t">
                            <td class="p-4 font-medium"><?= htmlspecialchars($article['title']) ?></td>
                            <td class="p-4 text-neutral-500"><?= htmlspecialchars($article['category_name']) ?></td>
                            <td class="p-4 text-neutral-500"><?= htmlspecialchars($article['created_at']) ?></td>
                            <td class="p-4 text-right">
                                <a href="/web-magazine/admin/edit.php?id=<?= $article['id'] ?>" class="text-sm text-neutral-600 hover:text-neutral-900">Edit</a>
                                <span class="text-neutral-300 mx-2">|</span>
                                <a href="/web-magazine/admin/index.php?delete=<?= $article['id'] ?>" class="text-sm text-red-500">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php render_footer(); ?>
