<?php
// php/db.php — подключение к SQLite
// База данных хранится в файле db/ggwp.sqlite
// Файл и таблица создаются автоматически при первом запуске

define('DB_PATH', __DIR__ . '/../db/ggwp.sqlite');

function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        // Создаём папку db/ если не существует
        $dir = dirname(DB_PATH);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        try {
            $pdo = new PDO('sqlite:' . DB_PATH);
            $pdo->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Создаём таблицу если не существует
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS users (
                    id         INTEGER PRIMARY KEY AUTOINCREMENT,
                    username   TEXT    NOT NULL UNIQUE COLLATE NOCASE,
                    password   TEXT    NOT NULL,
                    created_at TEXT    NOT NULL DEFAULT (datetime('now'))
                )
            ");
        } catch (PDOException $e) {
            http_response_code(500);
            die('Ошибка подключения к базе данных.');
        }
    }

    return $pdo;
}