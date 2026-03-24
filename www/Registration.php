<?php
// Registration.php
session_start();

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
    <title>GGWP — Регистрация</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
</head>
<body>
    <div class="wrapper2">
        <form action="php/register.php" method="POST" class="login register">
            <h1 class="login-title">Регистрация</h1>

            <?php if ($error): ?>
                <div class="form-error"><?= $error ?></div>
            <?php endif; ?>

            <div class="input-box">
                <input type="text" name="username" placeholder="Имя пользователя"
                       required minlength="3" maxlength="50"
                       pattern="[a-zA-Z0-9_]+" title="Только латинские буквы, цифры и _"
                       autocomplete="username">
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Пароль"
                       required minlength="6" autocomplete="new-password">
            </div>
            <div class="input-box">
                <input type="password" name="repeat_password" placeholder="Повторите пароль"
                       required minlength="6" autocomplete="new-password">
            </div>

            <button class="login-btn" type="submit">Зарегистрироваться</button>

            <p class="Register">
                Уже есть аккаунт?
                <a href="autorization.php">Войти</a>
            </p>
        </form>
    </div>
</body>
</html>