<?php
// autorization.php
session_start();

// Уже залогинен — на главную
if (!empty($_SESSION['user_id'])) {
    header('Location: Index.php');
    exit;
}

$error = htmlspecialchars($_GET['error'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GGWP — Вход</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
</head>
<body>
    <div class="wrapper2">
        <form action="php/login.php" method="POST" class="login">
            <h1 class="login-title">Вход</h1>

            <?php if ($error): ?>
                <div class="form-error"><?= $error ?></div>
            <?php endif; ?>

            <div class="input-box">
                <input type="text" name="username" placeholder="Имя пользователя" required autocomplete="username">
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Пароль" required autocomplete="current-password">
            </div>

            <button class="login-btn" type="submit">Войти</button>

            <p class="Register">
                Нет аккаунта?
                <a href="Registration.php">Зарегистрироваться</a>
            </p>
        </form>
    </div>
</body>
</html>