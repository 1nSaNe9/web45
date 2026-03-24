<?php
// php/register.php — обработка формы регистрации
session_start();

// Если уже залогинен — на главную
if (!empty($_SESSION['user_id'])) {
    header('Location: ../Index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/db.php';

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $repeat   = $_POST['repeat_password'] ?? '';

    // --- Валидация ---
    if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
        $error = 'Имя пользователя должно быть от 3 до 50 символов.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Имя пользователя может содержать только латинские буквы, цифры и _.';
    } elseif (mb_strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов.';
    } elseif ($password !== $repeat) {
        $error = 'Пароли не совпадают.';
    } else {
        $pdo = getDB();

        // Проверяем, не занят ли логин
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'Это имя пользователя уже занято.';
        } else {
            // Хэшируем пароль и сохраняем
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins  = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $ins->execute([$username, $hash]);

            // Сразу логиним
            $_SESSION['user_id']   = (int) $pdo->lastInsertId();
            $_SESSION['username']  = $username;

            header('Location: ../Index.php');
            exit;
        }
    }
}

// Передаём ошибку обратно в форму через GET-параметр (простой способ без шаблонизатора)
if ($error) {
    header('Location: ../Registration.php?error=' . urlencode($error));
    exit;
}