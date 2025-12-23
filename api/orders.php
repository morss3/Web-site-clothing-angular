<?php
// Получение истории заказов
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

try {
    // Получаем список заказов пользователя
    $stmt = $pdo->prepare("
        SELECT 
            o.order_id,
            o.status,
            o.total_amount,
            o.payment_method,
            o.payment_status,
            o.notes,
            o.created_at,
            ca.country,
            ca.city,
            ca.street,
            ca.house_number,
            ca.apartment,
            ca.postal_code,
            (
                SELECT COUNT(*) 
                FROM order_items oi 
                WHERE oi.order_id = o.order_id
            ) as items_count
        FROM orders o
        LEFT JOIN customer_addresses ca ON o.shipping_address_id = ca.address_id
        WHERE o.customer_id = ?
        ORDER BY o.created_at DESC
    ");
    
    $stmt->execute([$customer_id]);
    $orders = $stmt->fetchAll();
    
    // Форматируем заказы
    foreach ($orders as &$order) {
        $order['order_number'] = 'ORD-' . str_pad($order['order_id'], 6, '0', STR_PAD_LEFT);
        $order['total_amount'] = (float)$order['total_amount'];
        
        // Статус заказа на русском
        $status_translations = [
            'pending' => 'Ожидает обработки',
            'processing' => 'В обработке',
            'shipped' => 'Отправлен',
            'delivered' => 'Доставлен',
            'cancelled' => 'Отменен'
        ];
        $order['status_text'] = $status_translations[$order['status']] ?? $order['status'];
        
        // Статус оплаты на русском
        $payment_status_translations = [
            'pending' => 'Ожидает оплаты',
            'paid' => 'Оплачен',
            'failed' => 'Ошибка оплаты',
            'refunded' => 'Возвращен'
        ];
        $order['payment_status_text'] = $payment_status_translations[$order['payment_status']] ?? $order['payment_status'];
    }
    
    echo json_encode([
        'success' => true,
        'orders' => $orders
    ]);
    
} catch (PDOException $e) {
    error_log("Get orders error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Ошибка при получении заказов']);
}