<?php
// Конфигурация админки
session_start();

// Настройки
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123'); // Поменять на свой пароль
define('SESSION_TIMEOUT', 3600); // 1 час

// Проверка авторизации
function isLoggedIn() {
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        // Проверка времени сессии
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
            logout();
            return false;
        }
        $_SESSION['last_activity'] = time();
        return true;
    }
    return false;
}

// Выход из системы
function logout() {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Получение данных из JSON файлов
function getData($filename) {
    $filepath = __DIR__ . '/data/' . $filename;
    if (file_exists($filepath)) {
        $json = file_get_contents($filepath);
        return json_decode($json, true);
    }
    return [];
}

// Сохранение данных в JSON файлы
function saveData($filename, $data) {
    $filepath = __DIR__ . '/data/' . $filename;
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($filepath, $json);
}

// Защита от XSS
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}
?>