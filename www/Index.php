<?php
// Index.php — главная страница с авторизацией в шапке
session_start();

$loggedIn = !empty($_SESSION['user_id']);
$username = $loggedIn ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GGWP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
</head>
<body>
    <div class="wrapper">
        <header class="header header-main">
            <div class="container">
                <div class="header__inner">
                    <a href="Index.php" class="logo">
                        <img src="img/logo.svg" alt="GGWP" class="logo__img">
                    </a>
                    <nav class="menu" id="menu">
                        <ul class="menu__list">
                            <li class="menu__list-item">
                                <a href="Coushes.php" class="menu__list-link">Тренеры</a>
                            </li>
                            <li class="menu__list-item">
                                <a href="Games.php" class="menu__list-link">Игры</a>
                            </li>
                            <li class="menu__list-item">
                                <a href="AboutUs.php" class="menu__list-link">О нас</a>
                            </li>

                            <?php if ($loggedIn): ?>
                                <!-- Залогинен: показываем имя и кнопку выхода -->
                                <li class="menu__list-item menu__user">
                                    <span class="menu__username">👤 <?= $username ?></span>
                                </li>
                                <li class="menu__button-item">
                                    <a href="php/logout.php" class="menu__list-link">Выйти</a>
                                </li>
                            <?php else: ?>
                                <!-- Не залогинен: кнопка входа -->
                                <li class="menu__button-item">
                                    <a href="autorization.php" class="menu__list-link">Авторизация</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    <div class="burger" id="burger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </header>

        <main class="main">
            <section class="top">
                <img src="img/background-main.jpg" alt="" class="image">
                <h1 class="title">
                    GGWP — Это твой путь в индустрию соревновательных игр
                </h1>
            </section>
        </main>

        <footer class="footer">
            <div class="container">
                <nav class="footer_inner">
                    <a href="#" class="logo">
                        <img src="img/logo.svg" alt="" class="logo__img">
                    </a>
                    <ul class="footer__menu__item">
                        <p class="footer__menu-title">+7-987-688-93-15</p>
                        <p class="footer__menu-title">г.Ульяновск</p>
                    </ul>
                    <ul class="footer__menu__item">
                        <p class="footer__menu-title">Группа в телеграмм</p>
                    </ul>
                </nav>
            </div>
        </footer>
    </div>

    <script>
        const burger = document.getElementById('burger');
        const menu   = document.getElementById('menu');

        burger.addEventListener('click', () => {
            burger.classList.toggle('active');
            menu.classList.toggle('active');
        });

        menu.querySelectorAll('.menu__list-link').forEach(link => {
            link.addEventListener('click', () => {
                burger.classList.remove('active');
                menu.classList.remove('active');
            });
        });
    </script>
</body>
</html>