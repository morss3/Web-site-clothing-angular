<?php
// Обновление количества товара в корзине
// require_once '../includes/cors_headers.php';
// require_once '../config/config.php';
// require_once '../includes/session_start.php';
// require_once '../includes/auth_check.php';

// if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
//     http_response_code(405);
//     echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
//     exit();
// }

// // Для PUT запросов тоже нужно читать php://input
// $input = json_decode(file_get_contents('php://input'), true);

// if (json_last_error() !== JSON_ERROR_NONE) {
//     http_response_code(400);
//     echo json_encode(['success' => false, 'error' => 'Неверный JSON формат']);
//     exit();
// }

// // Валидация
// if (!isset($input['cart_item_id']) || !isset($input['quantity'])) {
//     http_response_code(400);
//     echo json_encode(['success' => false, 'error' => 'Не указаны cart_item_id или quantity']);
//     exit();
// }

// $cart_item_id = (int)$input['cart_item_id'];
// $quantity = (int)$input['quantity'];

// if ($quantity < 0) {
//     http_response_code(400);
//     echo json_encode(['success' => false, 'error' => 'Количество не может быть отрицательным']);
//     exit();
// }

// try {
//     // Получаем cart_id текущего пользователя/гостя
//     $current_cart_id = getOrCreateCartId($pdo);
    
//     // Проверяем, принадлежит ли cart_item_id текущей корзине
//     $stmt = $pdo->prepare("
//         SELECT ci.cart_item_id, ci.cart_id, ci.product_id, ci.size_id, ps.quantity as available_quantity
//         FROM cart_items ci
//         JOIN product_sizes ps ON ci.size_id = ps.size_id

//         JOIN products p ON ci.product_id = p.product_id

//         WHERE ci.cart_item_id = ?
//     ");
    
//     $stmt->execute([$cart_item_id]);
//     $cart_item = $stmt->fetch();
    
//     if (!$cart_item) {
//         http_response_code(404);
//         echo json_encode(['success' => false, 'error' => 'Товар в корзине не найден']);
//         exit();
//     }
    
//     // Проверяем, что товар принадлежит текущей корзине
//     if ($cart_item['cart_id'] !== $current_cart_id) {
//         http_response_code(403);
//         echo json_encode(['success' => false, 'error' => 'Нет доступа к этому товару корзины']);
//         exit();
//     }
    
//     if ($quantity === 0) {
//         // Удаляем товар из корзины
//         $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_item_id = ?");
//         $stmt->execute([$cart_item_id]);
//         $action = 'removed';
//     } else {
//         // Проверяем доступное количество
//         if ($cart_item['available_quantity'] < $quantity) {
//             http_response_code(400);
//             echo json_encode([
//                 'success' => false, 
//                 'error' => 'Недостаточно товара в наличии',
//                 'available' => $cart_item['available_quantity']
//             ]);
//             exit();
//         }
        
//         // Обновляем количество
//         $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?");
//         $stmt->execute([$quantity, $cart_item_id]);
//         $action = 'updated';
//     }
    
//     // Обновляем время изменения корзины
//     $stmt = $pdo->prepare("UPDATE carts SET updated_at = NOW() WHERE cart_id = ?");
//     $stmt->execute([$current_cart_id]);
    
//     echo json_encode([
//         'success' => true,
//         'message' => 'Корзина обновлена',
//         'action' => $action,
//         'quantity' => $quantity
//     ]);
    
// } catch (PDOException $e) {
//     error_log("Update cart error: " . $e->getMessage());
//     http_response_code(500);
//     echo json_encode([
//         'success' => false, 
//         'error' => 'Ошибка при обновлении корзины'
//     ]);
// }

// Обновление количества товара в корзине
require_once '../includes/cors_headers.php';
require_once '../config/config.php';
require_once '../includes/session_start.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

// Для PUT запросов тоже нужно читать php://input
$input = json_decode(file_get_contents('php://input'), true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Неверный JSON формат']);
    exit();
}

// Валидация - исправляем типы
if (!isset($input['cart_item_id']) || !isset($input['quantity'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Не указаны cart_item_id или quantity']);
    exit();
}

$cart_item_id = (int)$input['cart_item_id'];
$quantity = (int)$input['quantity']; // Гарантируем integer

if ($quantity < 1) { // Минимум 1
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Количество должно быть не менее 1']);
    exit();
}

try {
    // Получаем cart_id текущего пользователя/гостя
    $current_cart_id = getOrCreateCartId($pdo);
    
    // Проверяем, принадлежит ли cart_item_id текущей корзине
    $stmt = $pdo->prepare("
        SELECT ci.cart_item_id, ci.cart_id, ci.product_id, ci.size_id, 
               ps.quantity as available_quantity, ps.size_name,
               p.name as product_name
        FROM cart_items ci
        JOIN product_sizes ps ON ci.size_id = ps.size_id
        JOIN products p ON ci.product_id = p.product_id
        WHERE ci.cart_item_id = ?
    ");
    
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
    
    // Проверяем доступное количество
    if ($cart_item['available_quantity'] < $quantity) {
        http_response_code(400);
        echo json_encode([
            'success' => false, 
            'error' => 'Недостаточно товара в наличии',
            'available' => $cart_item['available_quantity'],
            'product' => $cart_item['product_name'],
            'size' => $cart_item['size_name']
        ]);
        exit();
    }
    
    // Обновляем количество - используем подготовленное выражение
    $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?");
    $stmt->execute([$quantity, $cart_item_id]);
    
    // Обновляем время изменения корзины
    $stmt = $pdo->prepare("UPDATE carts SET updated_at = NOW() WHERE cart_id = ?");
    $stmt->execute([$current_cart_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Количество обновлено',
        'quantity' => $quantity
    ]);
    
} catch (PDOException $e) {
    error_log("Update cart error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при обновлении корзины'
    ]);
}