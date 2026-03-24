<?php
session_start();
$loggedIn = !empty($_SESSION['user_id']);
$username = $loggedIn ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GGWP — Тренеры</title>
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
                                <li class="menu__list-item menu__user">
                                    <span class="menu__username">👤 <?= $username ?></span>
                                </li>
                                <li class="menu__button-item">
                                    <a href="php/logout.php" class="menu__list-link">Выйти</a>
                                </li>
                            <?php else: ?>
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
            </section>
            <section class="coaches">
                <h2>Наши тренеры</h2>
                <div class="coaches__container">
                    <div class="coach-card">
                        <img src="img/Danila.jpg" alt="Тренер 1" class="coach-image">
                        <h3>Данила</h3>
                        <p>Тренер по игре Apex Legends. Предатор всех сезонов, победитель нескольких турниров в про лиге. Более 5к часов в игре</p>
                    </div>
                    <div class="coach-card">
                        <img src="img/Alex.jpg" alt="Тренер 2" class="coach-image">
                        <h3>Александр</h3>
                        <p>Тренер по игре Dota2. Имеет многолетний опыт и более 7к часов в игре. В данный момент 8к ммр.</p>
                    </div>
                    <div class="coach-card">
                        <img src="img/Vasiliy.jpg" alt="Тренер 3" class="coach-image">
                        <h3>Василий</h3>
                        <p>Тренер Cs2. Отличное понимание игры, 5к часов опыта, 10 лвл фейсита</p>
                    </div>
                </div>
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