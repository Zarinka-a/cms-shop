<?php
require 'db.php';

$cats = $db->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$cat = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT);

if ($cat) {
    $stmt = $db->prepare('SELECT products.*, categories.name AS category FROM products JOIN categories ON products.category_id = categories.id WHERE category_id = ? ORDER BY products.title');
    $stmt->execute([$cat]);
} else {
    $stmt = $db->query('SELECT products.*, categories.name AS category FROM products JOIN categories ON products.category_id = categories.id ORDER BY products.title');
}

$movies = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reel Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top">
        <div class="wrap top-row">
            <a class="brand" href="index.php">Reel Store</a>
            <a class="admin-link" href="login.php">Admin</a>
        </div>
    </header>
    <main class="wrap">
        <section class="intro">
            <h1>Movies worth keeping</h1>
            <p>Browse digital editions and Blu-ray favorites.</p>
        </section>
        <nav class="filters" aria-label="Movie genres">
            <a class="<?= !$cat ? 'selected' : '' ?>" href="index.php">All movies</a>
            <?php foreach ($cats as $item): ?>
                <a class="<?= $cat === (int)$item['id'] ? 'selected' : '' ?>" href="index.php?cat=<?= (int)$item['id'] ?>"><?= h($item['name']) ?></a>
            <?php endforeach; ?>
        </nav>
        <section class="movie-grid">
            <?php foreach ($movies as $movie): ?>
                <article class="card">
                    <a class="poster-link" href="item.php?id=<?= (int)$movie['id'] ?>">
                        <img class="poster" src="<?= h($movie['image']) ?>" alt="<?= h($movie['title']) ?> poster">
                    </a>
                    <div class="card-body">
                        <p class="genre"><?= h($movie['category']) ?></p>
                        <h2><?= h($movie['title']) ?></h2>
                        <p class="price">$<?= number_format((float)$movie['price'], 2) ?></p>
                        <a class="button" href="item.php?id=<?= (int)$movie['id'] ?>">Details</a>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$movies): ?>
                <p>No movies found in this genre.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
