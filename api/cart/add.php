<?php
// Добавление товара в корзину
require_once '../includes/cors_headers.php';
require_once '../config/config.php';
require_once '../includes/session_start.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

// Проверяем Content-Type
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') === false) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Content-Type должен быть application/json']);
    exit();
}

// Читаем входные данные
$input = json_decode(file_get_contents('php://input'), true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Неверный JSON формат']);
    exit();
}

// Валидация
if (!isset($input['product_id']) || !isset($input['size_id']) || !isset($input['quantity'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Не указаны product_id, size_id или quantity']);
    exit();
}

$product_id = (int)$input['product_id'];
$size_id = (int)$input['size_id'];
$quantity = (int)$input['quantity'];

if ($quantity <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Количество должно быть больше 0']);
    exit();
}

try {
    // Проверяем существование товара и размера
    $stmt = $pdo->prepare("
        SELECT 
            p.product_id,
            p.is_active,
            ps.size_id,
            ps.quantity as available_quantity
        FROM products p
        JOIN product_sizes ps ON p.product_id = ps.product_id
        WHERE p.product_id = ? AND ps.size_id = ?
    ");
    
    $stmt->execute([$product_id, $size_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Товар или размер не найден']);
        exit();
    }
    
    if (!$product['is_active']) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Товар недоступен для заказа']);
        exit();
    }
    
    // Проверяем доступное количество
    if ($product['available_quantity'] < $quantity) {
        http_response_code(400);
        echo json_encode([
            'success' => false, 
            'error' => 'Недостаточно товара в наличии',
            'available' => $product['available_quantity']
        ]);
        exit();
    }
    
    // Получаем cart_id
    $cart_id = getOrCreateCartId($pdo);
    
    // Проверяем, есть ли уже такой товар в корзине
    $stmt = $pdo->prepare("
        SELECT cart_item_id, quantity 
        FROM cart_items 
        WHERE cart_id = ? AND product_id = ? AND size_id = ?
    ");
    
    $stmt->execute([$cart_id, $product_id, $size_id]);
    $existing_item = $stmt->fetch();
    
    if ($existing_item) {
        // Обновляем количество
        $new_quantity = $existing_item['quantity'] + $quantity;
        
        // Проверяем общее количество
        if ($product['available_quantity'] < $new_quantity) {
            http_response_code(400);
            echo json_encode([
                'success' => false, 
                'error' => 'Недостаточно товара в наличии. В корзине уже ' . $existing_item['quantity'] . ' шт.',
                'available' => $product['available_quantity'],
                'in_cart' => $existing_item['quantity']
            ]);
            exit();
        }
        
        $stmt = $pdo->prepare("
            UPDATE cart_items 
            SET quantity = ? 
            WHERE cart_item_id = ?
        ");
        
        $stmt->execute([$new_quantity, $existing_item['cart_item_id']]);
        $action = 'updated';
    } else {
        // Добавляем новый товар
        $stmt = $pdo->prepare("
            INSERT INTO cart_items (cart_id, product_id, size_id, quantity) 
            VALUES (?, ?, ?, ?)
        ");
        
        $stmt->execute([$cart_id, $product_id, $size_id, $quantity]);
        $action = 'added';
    }
    
    // Обновляем время изменения корзины
    $stmt = $pdo->prepare("UPDATE carts SET updated_at = NOW() WHERE cart_id = ?");
    $stmt->execute([$cart_id]);
    
    // Получаем обновленное количество товаров в корзине
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total_items FROM cart_items WHERE cart_id = ?");
    $stmt->execute([$cart_id]);
    $cart_total = $stmt->fetch();
    
    echo json_encode([
        'success' => true,
        'message' => 'Товар добавлен в корзину',
        'action' => $action,
        'cart_total_items' => (int)$cart_total['total_items'] ?? 0
    ]);
    
} catch (PDOException $e) {
    error_log("Add to cart error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при добавлении в корзину'
    ]);
}