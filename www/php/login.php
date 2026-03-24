<?php
// php/login.php — обработка формы входа
session_start();

if (!empty($_SESSION['user_id'])) {
    header('Location: ../Index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/db.php';

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Введите имя пользователя и пароль.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare('SELECT id, password FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Успешный вход — регенерируем сессию (защита от session fixation)
            session_regenerate_id(true);
            $_SESSION['user_id']  = (int) $user['id'];
            $_SESSION['username'] = $username;

            header('Location: ../Index.php');
            exit;
        } else {
            $error = 'Неверное имя пользователя или пароль.';
        }
    }
}

if ($error) {
    header('Location: ../autorization.php?error=' . urlencode($error));
    exit;
}