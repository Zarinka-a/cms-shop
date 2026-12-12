<?php
session_start();
require 'db.php';

if (isset($_SESSION['admin'])) {
    header('Location: admin.php');
    exit;
}

$err = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $err = 'Enter your login and password.';
    } else {
        $stmt = $db->prepare('SELECT id, login, password FROM admins WHERE login = ?');
        $stmt->execute([$login]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = $admin['login'];
            header('Location: admin.php');
            exit;
        }

        $err = 'Login or password is incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Reel Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top">
        <div class="wrap top-row">
            <a class="brand" href="index.php">Reel Store</a>
        </div>
    </header>
    <main class="wrap narrow">
        <section class="panel">
            <h1>Admin login</h1>
            <?php if ($err): ?>
                <p class="error"><?= h($err) ?></p>
            <?php endif; ?>
            <form method="post">
                <label for="login">Login</label>
                <input id="login" name="login" type="text" value="<?= h($login) ?>" required>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
                <button class="button" type="submit">Log in</button>
            </form>
        </section>
    </main>
</body>
</html>
