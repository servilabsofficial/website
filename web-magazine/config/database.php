<?php
$dbPath = __DIR__ . '/magazine.sqlite';
$initialize = !file_exists($dbPath);

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($initialize) {
        $schema = <<<SQL
        CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            password TEXT NOT NULL
        );
        CREATE TABLE categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT NOT NULL
        );
        CREATE TABLE articles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT NOT NULL,
            excerpt TEXT NOT NULL,
            content TEXT NOT NULL,
            image TEXT NOT NULL,
            author TEXT NOT NULL,
            created_at TEXT NOT NULL,
            category_id INTEGER NOT NULL,
            FOREIGN KEY(category_id) REFERENCES categories(id)
        );
        CREATE TABLE comments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            article_id INTEGER NOT NULL,
            author TEXT NOT NULL,
            body TEXT NOT NULL,
            created_at TEXT NOT NULL,
            FOREIGN KEY(article_id) REFERENCES articles(id)
        );
        SQL;
        $pdo->exec($schema);

        $pdo->exec("INSERT INTO users (name, email, password) VALUES
            ('Admin User', 'admin@lumenmag.com', 'password123')
        ");

        $pdo->exec("INSERT INTO categories (name, slug) VALUES
            ('News', 'news'),
            ('Lifestyle', 'lifestyle'),
            ('Tech', 'tech'),
            ('Reviews', 'reviews')
        ");

        $pdo->exec("INSERT INTO articles (title, slug, excerpt, content, image, author, created_at, category_id) VALUES
            ('The Future of Digital Minimalism', 'future-of-digital-minimalism', 'A look at how modern creators are embracing space and clarity in a crowded world.', 'Full article content on digital minimalism. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec nec orci vitae velit vulputate sollicitudin. Integer sit amet tincidunt lectus. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.', '/web-magazine/assets/img/feature-1.svg', 'Ava Chen', '2026-03-12', 3),
            ('Cityscapes and Slow Living', 'cityscapes-and-slow-living', 'Design-led living in fast-moving cities with curated rituals and mindful routines.', 'Full article content on city life and slow living. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.', '/web-magazine/assets/img/feature-2.svg', 'Liam Carter', '2026-03-10', 2),
            ('Inside the 2026 Smart Home', 'inside-the-2026-smart-home', 'Ambient intelligence and calm interfaces redefine comfort at home.', 'Full article content on smart homes. At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque.', '/web-magazine/assets/img/feature-3.svg', 'Maya Singh', '2026-03-08', 3),
            ('Review: The Aurora Fold', 'review-aurora-fold', 'A design-forward foldable device that blends hardware artistry with AI.', 'Full review content. Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur.', '/web-magazine/assets/img/review-1.svg', 'Noah Reed', '2026-03-05', 4),
            ('Week in Brief: Global Design Notes', 'week-in-brief-global-design-notes', 'A curated recap of the design stories shaping the week.', 'Full news content. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur.', '/web-magazine/assets/img/news-1.svg', 'Sophia Park', '2026-03-04', 1)
        ");

        $pdo->exec("INSERT INTO comments (article_id, author, body, created_at) VALUES
            (1, 'Jordan Lee', 'Loved the insights on minimalism. The visuals feel so calm.', '2026-03-13'),
            (1, 'Riley Kim', 'Great perspective on digital spaces. Looking forward to more!', '2026-03-14')
        ");
    }
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}

return $pdo;
