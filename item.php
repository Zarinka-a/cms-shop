<?php
require 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$movie = false;

if ($id) {
    $stmt = $db->prepare('SELECT products.*, categories.name AS category FROM products JOIN categories ON products.category_id = categories.id WHERE products.id = ?');
    $stmt->execute([$id]);
    $movie = $stmt->fetch();
}

if (!$movie) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $movie ? h($movie['title']) : 'Movie not found' ?> | Reel Store</title>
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
        <?php if ($movie): ?>
            <section class="detail">
                <img class="detail-poster" src="<?= h($movie['image']) ?>" alt="<?= h($movie['title']) ?> poster">
                <div class="detail-info">
                    <p class="genre"><?= h($movie['category']) ?></p>
                    <h1><?= h($movie['title']) ?></h1>
                    <p class="price">$<?= number_format((float)$movie['price'], 2) ?></p>
                    <p class="description"><?= nl2br(h($movie['description'])) ?></p>
                    <a class="button secondary" href="index.php">Back</a>
                </div>
            </section>
        <?php else: ?>
            <section class="intro">
                <h1>Movie not found</h1>
                <a class="button secondary" href="index.php">Back</a>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
