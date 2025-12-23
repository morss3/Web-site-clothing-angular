<?php
// Получение содержимого корзины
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
    
    // Получаем товары из корзины с полной информацией
    $stmt = $pdo->prepare("
        SELECT 
            ci.cart_item_id,
            ci.product_id,
            ci.size_id,
            ci.quantity,
            p.name as product_name,
            p.slug as product_slug,
            p.price,
            p.discount_price,
            ps.size_name,
            pi.image_url,
            p.quantity as available_quantity,
            ps.quantity as available_size_quantity
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.product_id
        JOIN product_sizes ps ON ci.size_id = ps.size_id
        LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_main = 1
        WHERE ci.cart_id = ?
        ORDER BY ci.added_at DESC
    ");
    
    $stmt->execute([$cart_id]);
    $items = $stmt->fetchAll();
    
    // Рассчитываем общую стоимость
    $total = 0;
    $items_count = 0;
    
    foreach ($items as &$item) {
        // Используем discount_price если есть, иначе обычную цену
        $price = $item['discount_price'] ?: $item['price'];
        $item['item_total'] = $price * $item['quantity'];
        $total += $item['item_total'];
        $items_count += $item['quantity'];
        
        // Форматируем цены
        $item['price'] = (float)$item['price'];
        $item['discount_price'] = $item['discount_price'] ? (float)$item['discount_price'] : null;
        $item['item_total'] = (float)$item['item_total'];
    }
    
    echo json_encode([
        'success' => true,
        'cart_id' => $cart_id,
        'items' => $items,
        'summary' => [
            'total_items' => $items_count,
            'total_price' => (float)$total,
            'formatted_total' => number_format($total, 2, '.', ' ')
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Get cart error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при получении корзины'
    ]);
}