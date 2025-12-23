<?php
// Удаление товара из корзины
require_once '../includes/cors_headers.php';
require_once '../config/config.php';
require_once '../includes/session_start.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

// Для DELETE запросов можно передавать данные в query string или в теле
if (!empty($_GET['cart_item_id'])) {
    $cart_item_id = (int)$_GET['cart_item_id'];
} else {
    $input = json_decode(file_get_contents('php://input'), true);
    $cart_item_id = isset($input['cart_item_id']) ? (int)$input['cart_item_id'] : 0;
}

if ($cart_item_id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Не указан cart_item_id']);
    exit();
}

try {
    // Получаем cart_id текущего пользователя/гостя
    $current_cart_id = getOrCreateCartId($pdo);
    
    // Проверяем, принадлежит ли cart_item_id текущей корзине
    $stmt = $pdo->prepare("SELECT cart_item_id, cart_id FROM cart_items WHERE cart_item_id = ?");
    $stmt->execute([$cart_item_id]);
    $cart_item = $stmt->fetch();
    
    if (!$cart_item) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Товар в корзине не найден']);
        exit();
    }
    
    // Проверяем, что товар принадлежит текущей корзине
    if ($cart_item['cart_id'] !== $current_cart_id) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Нет доступа к этому товару корзины']);
        exit();
    }
    
    // Удаляем товар
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_item_id = ?");
    $stmt->execute([$cart_item_id]);
    
    // Обновляем время изменения корзины
    $stmt = $pdo->prepare("UPDATE carts SET updated_at = NOW() WHERE cart_id = ?");
    $stmt->execute([$current_cart_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Товар удален из корзины'
    ]);
    
} catch (PDOException $e) {
    error_log("Remove from cart error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при удалении из корзины'
    ]);
}