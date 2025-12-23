<?php
// Получение количества товаров в корзине (быстрый запрос для шапки)
require_once '../includes/cors_headers.php';
require_once '../config/config.php';
require_once '../includes/session_start.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

try {
    // Получаем cart_id
    $cart_id = getOrCreateCartId($pdo);
    
    // Получаем общее количество товаров в корзине
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total_items FROM cart_items WHERE cart_id = ?");
    $stmt->execute([$cart_id]);
    $result = $stmt->fetch();
    
    $total_items = (int)($result['total_items'] ?? 0);
    
    echo json_encode([
        'success' => true,
        'total_items' => $total_items,
        'has_items' => $total_items > 0
    ]);
    
} catch (PDOException $e) {
    error_log("Cart count error: " . $e->getMessage());
    // В случае ошибки возвращаем 0
    echo json_encode([
        'success' => true,
        'total_items' => 0,
        'has_items' => false
    ]);
}