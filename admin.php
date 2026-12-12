<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id) {
        $stmt = $db->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
    }

    header('Location: admin.php');
    exit;
}

$movies = $db->query('SELECT products.id, products.title, products.price, categories.name AS category FROM products JOIN categories ON products.category_id = categories.id ORDER BY products.title')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Reel Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top">
        <div class="wrap top-row">
            <a class="brand" href="index.php">Reel Store</a>
            <a class="admin-link" href="logout.php">Log out</a>
        </div>
    </header>
    <main class="wrap">
        <div class="page-head">
            <h1>Movies</h1>
            <a class="button" href="add.php">Add Movie</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Genre</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movies as $movie): ?>
                        <tr>
                            <td><?= h($movie['title']) ?></td>
                            <td><?= h($movie['category']) ?></td>
                            <td>$<?= number_format((float)$movie['price'], 2) ?></td>
                            <td class="actions">
                                <a class="button small secondary" href="edit.php?id=<?= (int)$movie['id'] ?>">Edit</a>
                                <form method="post" onsubmit="return confirm('Delete this movie?');">
                                    <input type="hidden" name="id" value="<?= (int)$movie['id'] ?>">
                                    <button class="button small danger" type="submit" name="delete" value="1">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$movies): ?>
                        <tr><td colspan="4">No movies have been added.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
