<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: admin.php');
    exit;
}

$stmt = $db->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$movie = $stmt->fetch();

if (!$movie) {
    http_response_code(404);
    exit('Movie not found.');
}

$cats = $db->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$title = $movie['title'];
$cat = $movie['category_id'];
$price = $movie['price'];
$desc = $movie['description'];
$image = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $cat = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT) ?: '';
    $price = trim($_POST['price'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if ($title === '' || $cat === '' || $price === '' || $desc === '') {
        $err = 'Fill in all required fields.';
    } elseif (!is_numeric($price) || (float)$price <= 0) {
        $err = 'Price must be greater than 0.';
    } else {
        $stmt = $db->prepare('SELECT id FROM categories WHERE id = ?');
        $stmt->execute([$cat]);

        if (!$stmt->fetch()) {
            $err = 'Choose a valid genre.';
        }
    }

    $file = $_FILES['image_file'] ?? null;
    $hasFile = $file && $file['error'] !== UPLOAD_ERR_NO_FILE;
    $path = $movie['image'];

    if (!$err && $hasFile) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $err = 'The image upload failed.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $err = 'The image must be smaller than 5 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $types = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($types[$mime])) {
                $err = 'Use a JPG, PNG, or WebP image.';
            } else {
                $path = 'uploads/' . bin2hex(random_bytes(16)) . '.' . $types[$mime];

                if (!move_uploaded_file($file['tmp_name'], $path)) {
                    $err = 'The image could not be saved.';
                }
            }
        }
    } elseif (!$err && $image !== '') {
        $url = filter_var($image, FILTER_VALIDATE_URL);
        $scheme = $url ? parse_url($image, PHP_URL_SCHEME) : '';

        if (!$url || !in_array(strtolower($scheme), ['http', 'https'], true)) {
            $err = 'Enter a valid image URL.';
        } else {
            $path = $image;
        }
    }

    if (!$err) {
        $stmt = $db->prepare('UPDATE products SET category_id = ?, title = ?, price = ?, description = ?, image = ? WHERE id = ?');
        $stmt->execute([$cat, $title, $price, $desc, $path, $id]);
        header('Location: admin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Movie | Reel Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top">
        <div class="wrap top-row">
            <a class="brand" href="index.php">Reel Store</a>
            <a class="admin-link" href="logout.php">Log out</a>
        </div>
    </header>
    <main class="wrap narrow">
        <section class="panel">
            <h1>Edit movie</h1>
            <?php if ($err): ?>
                <p class="error"><?= h($err) ?></p>
            <?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" value="<?= h($title) ?>" required>
                <label for="category_id">Genre</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Choose a genre</option>
                    <?php foreach ($cats as $item): ?>
                        <option value="<?= (int)$item['id'] ?>" <?= (string)$cat === (string)$item['id'] ? 'selected' : '' ?>><?= h($item['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="price">Price</label>
                <input id="price" name="price" type="number" min="0.01" step="0.01" value="<?= h($price) ?>" required>
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="6" required><?= h($desc) ?></textarea>
                <label for="image_file">Replace poster with a file</label>
                <input id="image_file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp">
                <label for="image">Or replace poster with an image URL</label>
                <input id="image" name="image" type="url" value="<?= h($image) ?>">
                <p class="hint">Leave both image fields empty to keep the current poster. JPG, PNG, and WebP files up to 5 MB are accepted.</p>
                <div class="form-actions">
                    <button class="button" type="submit">Save Changes</button>
                    <a class="button secondary" href="admin.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
