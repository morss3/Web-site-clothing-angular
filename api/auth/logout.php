<?php
// Включаем необходимые файлы
require_once '../config/config.php';
require_once '../includes/session_start.php';
require_once '../includes/cors_headers.php';

// Разрешаем только POST запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

try {
    // Очищаем сессию
    $_SESSION = [];
    
    // Если нужно полностью уничтожить сессию
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    
    // Уничтожаем сессию
    session_destroy();
    
    echo json_encode([
        'success' => true,
        'message' => 'Выход выполнен успешно'
    ]);
    
} catch (Exception $e) {
    error_log("Logout error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при выходе'
    ]);
}