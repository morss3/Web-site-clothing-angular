<?php
// Оформление заказа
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

try {
    // Читаем входные данные
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Валидация
    if (!isset($input['shipping_address_id']) || $input['shipping_address_id'] <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Не указан адрес доставки']);
        exit();
    }
    
    $shipping_address_id = (int)$input['shipping_address_id'];
    $payment_method = isset($input['payment_method']) ? trim($input['payment_method']) : 'cash';
    $notes = isset($input['notes']) ? trim($input['notes']) : null;
    
    // Проверяем, принадлежит ли адрес пользователю
    $stmt = $pdo->prepare("
        SELECT address_id 
        FROM customer_addresses 
        WHERE address_id = ? AND customer_id = ?
    ");
    $stmt->execute([$shipping_address_id, $customer_id]);
    
    if ($stmt->rowCount() == 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Адрес доставки не найден']);
        exit();
    }
    
    // Получаем cart_id пользователя
    $stmt = $pdo->prepare("SELECT cart_id FROM carts WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    $cart = $stmt->fetch();
    
    if (!$cart) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Корзина пуста']);
        exit();
    }
    
    $cart_id = $cart['cart_id'];
    
    // Получаем товары из корзины
    $stmt = $pdo->prepare("
        SELECT 
            ci.product_id,
            ci.size_id,
            ci.quantity,
            p.price,
            p.discount_price,
            p.name as product_name,
            ps.size_name,
            p.quantity as product_total_quantity,
            ps.quantity as size_quantity
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.product_id
        JOIN product_sizes ps ON ci.size_id = ps.size_id
        WHERE ci.cart_id = ?
    ");
    $stmt->execute([$cart_id]);
    $cart_items = $stmt->fetchAll();
    
    if (empty($cart_items)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Корзина пуста']);
        exit();
    }
    
    // Проверяем наличие товаров и резервируем
    foreach ($cart_items as $item) {
        // Проверяем общее количество товара
        if ($item['product_total_quantity'] < $item['quantity']) {
            http_response_code(400);
            echo json_encode([
                'success' => false, 
                'error' => 'Товар "' . $item['product_name'] . '" недоступен в нужном количестве'
            ]);
            exit();
        }
        
        // Проверяем количество по размеру
        if ($item['size_quantity'] < $item['quantity']) {
            http_response_code(400);
            echo json_encode([
                'success' => false, 
                'error' => 'Товар "' . $item['product_name'] . '" размера ' . $item['size_name'] . ' недоступен в нужном количестве'
            ]);
            exit();
        }
    }
    
    // Рассчитываем общую сумму
    $total_amount = 0;
    foreach ($cart_items as $item) {
        $price = $item['discount_price'] ?: $item['price'];
        $total_amount += $price * $item['quantity'];
    }
    
    // Начинаем транзакцию
    $pdo->beginTransaction();
    
    try {
        // Создаем заказ
        $stmt = $pdo->prepare("
            INSERT INTO orders 
            (customer_id, cart_id, status, total_amount, shipping_address_id, payment_method, payment_status, notes) 
            VALUES (?, ?, 'pending', ?, ?, ?, 'pending', ?)
        ");
        
        $stmt->execute([
            $customer_id,
            $cart_id,
            $total_amount,
            $shipping_address_id,
            $payment_method,
            $notes
        ]);
        
        $order_id = $pdo->lastInsertId();
        
        // Добавляем товары в заказ
        foreach ($cart_items as $item) {
            $price = $item['discount_price'] ?: $item['price'];
            
            $stmt = $pdo->prepare("
                INSERT INTO order_items 
                (order_id, product_id, size_id, quantity, price, discount_price) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $order_id,
                $item['product_id'],
                $item['size_id'],
                $item['quantity'],
                $item['price'],
                $item['discount_price']
            ]);
            
            // Резервируем товары (уменьшаем количество)
            $stmt = $pdo->prepare("
                UPDATE product_sizes 
                SET quantity = quantity - ? 
                WHERE size_id = ?
            ");
            $stmt->execute([$item['quantity'], $item['size_id']]);
            
            // Обновляем общее количество товара
            $stmt = $pdo->prepare("
                UPDATE products 
                SET quantity = quantity - ? 
                WHERE product_id = ?
            ");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Очищаем корзину
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_id = ?");
        $stmt->execute([$cart_id]);
        
        // Обновляем время корзины
        $stmt = $pdo->prepare("UPDATE carts SET updated_at = NOW() WHERE cart_id = ?");
        $stmt->execute([$cart_id]);
        
        // Фиксируем транзакцию
        $pdo->commit();
        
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
            JOIN customer_addresses ca ON o.shipping_address_id = ca.address_id
            WHERE o.order_id = ?
        ");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch();
        
        // Получаем товары заказа
        $stmt = $pdo->prepare("
            SELECT 
                oi.*,
                p.name as product_name,
                ps.size_name
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            JOIN product_sizes ps ON oi.size_id = ps.size_id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order_id]);
        $order_items = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'message' => 'Заказ оформлен успешно',
            'order' => [
                'order_id' => $order_id,
                'order_number' => 'ORD-' . str_pad($order_id, 6, '0', STR_PAD_LEFT),
                'total_amount' => $total_amount,
                'status' => 'pending',
                'items' => $order_items,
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
        
    } catch (Exception $e) {
        // Откатываем транзакцию при ошибке
        $pdo->rollBack();
        throw $e;
    }
    
} catch (PDOException $e) {
    error_log("Checkout error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при оформлении заказа: ' . $e->getMessage()
    ]);
}