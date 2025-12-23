<?php
// Включаем необходимые файлы
require_once '../config/config.php';
require_once '../includes/session_start.php';
require_once '../includes/cors_headers.php';
require_once '../includes/auth_check.php';

// Разрешаем только GET запросы
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

try {
    // Проверяем авторизацию
    if (!isLoggedIn()) {
        echo json_encode([
            'success' => false,
            'isLoggedIn' => false,
            'error' => 'Не авторизован'
        ]);
        exit();
    }
    
    // Получаем данные пользователя
    $stmt = $pdo->prepare("
        SELECT customer_id, first_name, last_name, email, phone, created_at 
        FROM customers 
        WHERE customer_id = ?
    ");
    $stmt->execute([getCurrentCustomerId()]);
    $user = $stmt->fetch();
    
    if (!$user) {
        // Пользователь не найден в БД, но есть в сессии - очищаем сессию
        session_destroy();
        echo json_encode([
            'success' => false,
            'isLoggedIn' => false,
            'error' => 'Пользователь не найден'
        ]);
        exit();
    }
    
    echo json_encode([
        'success' => true,
        'isLoggedIn' => true,
        'customer' => $user
    ]);
    
} catch (PDOException $e) {
    error_log("Get user error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при получении данных пользователя'
    ]);
}