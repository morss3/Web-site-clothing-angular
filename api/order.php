<?php
// Получение деталей заказа
require_once 'includes/cors_headers.php';
require_once 'config/config.php';
require_once 'includes/session_start.php';
require_once 'includes/auth_check.php';

// Проверяем авторизацию
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Требуется авторизация']);
    exit();
}

$customer_id = getCurrentCustomerId();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

// Получаем ID заказа
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Не указан ID заказа']);
    exit();
}

try {
    // Получаем информацию о заказе
    $stmt = $pdo->prepare("
        SELECT 
            o.*,
            ca.country,
            ca.city,
            ca.street,
            ca.house_number,
            ca.apartment,
            ca.postal_code
        FROM orders o
        LEFT JOIN customer_addresses ca ON o.shipping_address_id = ca.address_id
        WHERE o.order_id = ? AND o.customer_id = ?
    ");
    
    $stmt->execute([$order_id, $customer_id]);
    $order = $stmt->fetch();
    
    if (!$order) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Заказ не найден']);
        exit();
    }
    
    // Получаем товары заказа
    $stmt = $pdo->prepare("
        SELECT 
            oi.*,
            p.name as product_name,
            p.slug as product_slug,
            ps.size_name,
            (
                SELECT image_url 
                FROM product_images 
                WHERE product_id = p.product_id AND is_main = 1 
                LIMIT 1
            ) as product_image
        FROM order_items oi
        JOIN products p ON oi.product_id = p.product_id
        JOIN product_sizes ps ON oi.size_id = ps.size_id
        WHERE oi.order_id = ?
        ORDER BY oi.order_item_id
    ");
    
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll();
    
    // Рассчитываем итоговые суммы
    $subtotal = 0;
    $discount_total = 0;
    
    foreach ($order_items as &$item) {
        $item['item_total'] = $item['price'] * $item['quantity'];
        $subtotal += $item['item_total'];
        
        if ($item['discount_price']) {
            $discount_total += ($item['price'] - $item['discount_price']) * $item['quantity'];
        }
        
        // Форматируем цены
        $item['price'] = (float)$item['price'];
        $item['discount_price'] = $item['discount_price'] ? (float)$item['discount_price'] : null;
        $item['item_total'] = (float)$item['item_total'];
    }
    
    // Статус заказа на русском
    $status_translations = [
        'pending' => 'Ожидает обработки',
        'processing' => 'В обработке',
        'shipped' => 'Отправлен',
        'delivered' => 'Доставлен',
        'cancelled' => 'Отменен'
    ];
    
    // Статус оплаты на русском
    $payment_status_translations = [
        'pending' => 'Ожидает оплаты',
        'paid' => 'Оплачен',
        'failed' => 'Ошибка оплаты',
        'refunded' => 'Возвращен'
    ];
    
    echo json_encode([
        'success' => true,
        'order' => [
            'order_id' => $order['order_id'],
            'order_number' => 'ORD-' . str_pad($order['order_id'], 6, '0', STR_PAD_LEFT),
            'status' => $order['status'],
            'status_text' => $status_translations[$order['status']] ?? $order['status'],
            'total_amount' => (float)$order['total_amount'],
            'payment_method' => $order['payment_method'],
            'payment_status' => $order['payment_status'],
            'payment_status_text' => $payment_status_translations[$order['payment_status']] ?? $order['payment_status'],
            'notes' => $order['notes'],
            'created_at' => $order['created_at'],
            'items' => $order_items,
            'summary' => [
                'subtotal' => (float)$subtotal,
                'discount_total' => (float)$discount_total,
                'total' => (float)$order['total_amount']
            ],
            'shipping_address' => [
                'country' => $order['country'],
                'city' => $order['city'],
                'street' => $order['street'],
                'house_number' => $order['house_number'],
                'apartment' => $order['apartment'],
                'postal_code' => $order['postal_code']
            ]
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Get order details error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Ошибка при получении деталей заказа']);
}