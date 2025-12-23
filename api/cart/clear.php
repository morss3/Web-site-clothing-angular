<?php
// Очистка всей корзины
require_once '../includes/cors_headers.php';
require_once '../config/config.php';
require_once '../includes/session_start.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

try {
    // Получаем cart_id текущего пользователя/гостя
    $current_cart_id = getOrCreateCartId($pdo);
    
    // Удаляем все товары из корзины
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_id = ?");
    $stmt->execute([$current_cart_id]);
    
    // Обновляем время изменения корзины
    $stmt = $pdo->prepare("UPDATE carts SET updated_at = NOW() WHERE cart_id = ?");
    $stmt->execute([$current_cart_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Корзина очищена'
    ]);
    
} catch (PDOException $e) {
    error_log("Clear cart error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при очистке корзины'
    ]);
}