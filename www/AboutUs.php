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
    <title>GGWP — О нас</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style copy.css">
    <link rel="stylesheet" href="css/about.css">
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
            <section class="about-section">

                <!-- ИГРА -->
                <div class="game-wrapper">
                    <div class="game-title">Проверь реакцию</div>

                    <!-- Счёт и статус скрыты до старта -->
                    <div class="game-score" id="gameScore" style="visibility:hidden">Очки: 0 / 3</div>
                    <div class="game-status" id="gameStatus" style="visibility:hidden">Запоминай плитку…</div>

                    <div class="game-grid locked" id="gameGrid"></div>

                    <!-- Кнопка старта — видна сразу -->
                    <button class="game-start" id="gameStart">Начать игру</button>

                    <!-- Кнопка рестарта — появляется после конца игры -->
                    <button class="game-restart" id="gameRestart">Сыграть ещё раз</button>
                </div>

                <!-- О НАС -->
                <div class="about-text">
                    <strong>GGWP</strong> — платформа для тех, кто хочет расти в соревновательных играх.
                    Мы объединяем опытных тренеров и амбициозных игроков, чтобы каждый мог достичь
                    своего максимума — будь то первый ранг в CS2, Immortal в Dota&nbsp;2 или Predator в Apex.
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

    <!-- Burger -->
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

    <!-- ИГРА -->
    <script>
    (() => {
        const TOTAL     = 12;
        const WIN_SCORE = 3;
        const FLASH_MS  = 100;
        const DELAY_MS  = 1500;

        const grid       = document.getElementById('gameGrid');
        const statusEl   = document.getElementById('gameStatus');
        const scoreEl    = document.getElementById('gameScore');
        const startBtn   = document.getElementById('gameStart');
        const restartBtn = document.getElementById('gameRestart');

        let score     = 0;
        let targetIdx = -1;
        let accepting = false;

        // Создаём плитки
        const tiles = [];
        for (let i = 0; i < TOTAL; i++) {
            const t = document.createElement('div');
            t.className = 'tile';
            t.addEventListener('click', () => onTileClick(i));
            grid.appendChild(t);
            tiles.push(t);
        }

        function updateScore() {
            scoreEl.textContent = 'Очки: ' + score + ' / ' + WIN_SCORE;
        }

        function clearTiles() {
            tiles.forEach(t => t.classList.remove('flash', 'correct', 'wrong'));
        }

        function startRound() {
            clearTiles();
            accepting = false;
            grid.classList.add('locked');
            restartBtn.classList.remove('visible');

            targetIdx = Math.floor(Math.random() * TOTAL);

            statusEl.className   = 'game-status';
            statusEl.textContent = 'Запоминай плитку…';

            setTimeout(() => {
                tiles[targetIdx].classList.add('flash');

                setTimeout(() => {
                    tiles[targetIdx].classList.remove('flash');
                    accepting = true;
                    grid.classList.remove('locked');
                    statusEl.textContent = 'Где она была?';
                }, FLASH_MS);

            }, DELAY_MS);
        }

        function onTileClick(idx) {
            if (!accepting) return;
            accepting = false;
            grid.classList.add('locked');

            if (idx === targetIdx) {
                tiles[idx].classList.add('correct');
                score++;
                updateScore();

                if (score >= WIN_SCORE) {
                    statusEl.className   = 'game-status win';
                    statusEl.textContent = '🏆 Победа!';
                    restartBtn.classList.add('visible');
                } else {
                    statusEl.className   = 'game-status';
                    statusEl.textContent = '✓ Верно!';
                    setTimeout(startRound, 800);
                }
            } else {
                tiles[idx].classList.add('wrong');
                tiles[targetIdx].classList.add('correct');
                statusEl.className   = 'game-status lose';
                statusEl.textContent = '✗ Промах. Игра окончена!';
                restartBtn.classList.add('visible');
            }
        }

        // Кнопка «Начать игру»
        startBtn.addEventListener('click', () => {
            startBtn.style.display    = 'none';
            scoreEl.style.visibility  = 'visible';
            statusEl.style.visibility = 'visible';
            startRound();
        });

        // Кнопка «Сыграть ещё раз»
        restartBtn.addEventListener('click', () => {
            score = 0;
            updateScore();
            restartBtn.classList.remove('visible');
            startRound();
        });

    })();
    </script>
</body>
</html>