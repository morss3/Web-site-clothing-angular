<?php
require_once '/../config/config.php';
require_once '/../includes/session_start.php';
require_once '/../includes/cors_headers.php';
require_once '/../includes/auth_check.php';

// Разрешаем GET запросы
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

try {
    if (isLoggedIn()) {
        // Получаем минимальные данные пользователя для проверки
        $stmt = $pdo->prepare("
            SELECT customer_id, first_name, email 
            FROM customers 
            WHERE customer_id = ?
        ");
        $stmt->execute([getCurrentCustomerId()]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo json_encode([
                'success' => true,
                'isLoggedIn' => true,
                'customer' => $user
            ]);
        } else {
            session_destroy();
            echo json_encode([
                'success' => false,
                'isLoggedIn' => false
            ]);
        }
    } else {
        echo json_encode([
            'success' => true,
            'isLoggedIn' => false
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Auth check error: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка проверки авторизации',
        'isLoggedIn' => false
    ]);
}