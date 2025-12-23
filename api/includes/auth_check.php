<?php
// Этот файл подключается в тех API, которые требуют авторизации

// Проверяем, авторизован ли пользователь
function isLoggedIn() {
    return isset($_SESSION['customer_id']) && !empty($_SESSION['customer_id']);
}

// Получаем ID текущего пользователя
function getCurrentCustomerId() {
    return $_SESSION['customer_id'] ?? null;
}

// Проверка и завершение если не авторизован
function requireAuth() {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'Требуется авторизация'
        ]);
        exit();
    }
}

// Получаем или создаем cart_id (общая функция для корзины)
// function getOrCreateCartId($pdo) {
//     // Если пользователь авторизован
//     if (isLoggedIn()) {
//         $customer_id = getCurrentCustomerId();
        
//         // Ищем существующую корзину для пользователя
//         $stmt = $pdo->prepare("SELECT cart_id FROM carts WHERE customer_id = ?");
//         $stmt->execute([$customer_id]);
//         $cart = $stmt->fetch();
        
//         if ($cart) {
//             return $cart['cart_id'];
//         } else {
//             // Создаем новую корзину для пользователя
//             $cart_id = uniqid('cart_', true) . '_' . $customer_id;
//             $stmt = $pdo->prepare("INSERT INTO carts (cart_id, customer_id) VALUES (?, ?)");
//             $stmt->execute([$cart_id, $customer_id]);
//             return $cart_id;
//         }
//     } else {
//         // Для гостя используем session_id
//         $session_id = session_id();
//         $cart_id = 'guest_' . $session_id;
        
//         // Проверяем, существует ли уже корзина для этой сессии
//         $stmt = $pdo->prepare("SELECT cart_id FROM carts WHERE cart_id = ?");
//         $stmt->execute([$cart_id]);
//         $cart = $stmt->fetch();
        
//         if (!$cart) {
//             // Создаем новую корзину для гостя
//             $stmt = $pdo->prepare("INSERT INTO carts (cart_id, customer_id) VALUES (?, NULL)");
//             $stmt->execute([$cart_id]);
//         }
        
//         return $cart_id;
//     }
// }
// Но лучше переделать getOrCreateCartId:
function getOrCreateCartId($pdo) {
    // Если пользователь авторизован
    if (isLoggedIn()) {
        $customer_id = getCurrentCustomerId();
        
        // Ищем существующую корзину для пользователя
        $stmt = $pdo->prepare("SELECT cart_id FROM carts WHERE customer_id = ?");
        $stmt->execute([$customer_id]);
        $cart = $stmt->fetch();
        
        if ($cart) {
            return $cart['cart_id'];
        } else {
            // Создаем новую корзину для пользователя
            $cart_id = uniqid('cart_', true) . '_' . $customer_id;
            $stmt = $pdo->prepare("INSERT INTO carts (cart_id, customer_id) VALUES (?, ?)");
            $stmt->execute([$cart_id, $customer_id]);
            return $cart_id;
        }
    } else {
        // Для гостя используем session_id
        $session_id = session_id();
        $cart_id = 'guest_' . $session_id;
        
        // Проверяем, существует ли уже корзина для этой сессии
        $stmt = $pdo->prepare("SELECT cart_id FROM carts WHERE cart_id = ?");
        $stmt->execute([$cart_id]);
        $cart = $stmt->fetch();
        
        if (!$cart) {
            // Создаем новую корзину для гостя
            $stmt = $pdo->prepare("INSERT INTO carts (cart_id, customer_id) VALUES (?, NULL)");
            $stmt->execute([$cart_id]);
        }
        
        // Сохраняем guest_cart_id в сессии для будущего слияния
        $_SESSION['guest_cart_id'] = $cart_id;
        
        return $cart_id;
    }
}

// Функция для связывания гостевой корзины с пользователем при авторизации
// function mergeGuestCartWithUser($pdo, $guest_cart_id, $customer_id) {
//     try {
//         // Находим пользовательскую корзину
//         $stmt = $pdo->prepare("SELECT cart_id FROM carts WHERE customer_id = ?");
//         $stmt->execute([$customer_id]);
//         $user_cart = $stmt->fetch();
        
//         if ($user_cart) {
//             // Если у пользователя уже есть корзина, переносим товары из гостевой
//             $stmt = $pdo->prepare("
//                 UPDATE cart_items 
//                 SET cart_id = ? 
//                 WHERE cart_id = ?
//             ");
//             $stmt->execute([$user_cart['cart_id'], $guest_cart_id]);
            
//             // Удаляем гостевую корзину
//             $stmt = $pdo->prepare("DELETE FROM carts WHERE cart_id = ?");
//             $stmt->execute([$guest_cart_id]);
            
//             return $user_cart['cart_id'];
//         } else {
//             // Если у пользователя нет корзины, привязываем гостевую к нему
//             $stmt = $pdo->prepare("
//                 UPDATE carts 
//                 SET customer_id = ? 
//                 WHERE cart_id = ?
//             ");
//             $stmt->execute([$customer_id, $guest_cart_id]);
            
//             return $guest_cart_id;
//         }
//     } catch (PDOException $e) {
//         error_log("Cart merge error: " . $e->getMessage());
//         return $guest_cart_id;
//     }
// }
// Функция для связывания гостевой корзины с пользователем при авторизации
function mergeGuestCartWithUser($pdo, $guest_cart_id, $customer_id) {
    try {
        // Находим или создаем пользовательскую корзину
        $stmt = $pdo->prepare("SELECT cart_id FROM carts WHERE customer_id = ?");
        $stmt->execute([$customer_id]);
        $user_cart = $stmt->fetch();
        
        if (!$user_cart) {
            // Создаем новую корзину для пользователя
            $user_cart_id = uniqid('cart_', true) . '_' . $customer_id;
            $stmt = $pdo->prepare("INSERT INTO carts (cart_id, customer_id) VALUES (?, ?)");
            $stmt->execute([$user_cart_id, $customer_id]);
            $user_cart = ['cart_id' => $user_cart_id];
        }
        
        $user_cart_id = $user_cart['cart_id'];
        
        // Получаем товары из гостевой корзины
        $stmt = $pdo->prepare("
            SELECT ci.product_id, ci.size_id, ci.quantity,
                   ps.quantity as available_quantity
            FROM cart_items ci
            JOIN product_sizes ps ON ci.product_id = ps.product_id AND ci.size_id = ps.size_id
            WHERE ci.cart_id = ?
        ");
        $stmt->execute([$guest_cart_id]);
        $guest_items = $stmt->fetchAll();
        
        if (empty($guest_items)) {
            // Если в гостевой корзине нет товаров, просто удаляем ее
            $stmt = $pdo->prepare("DELETE FROM carts WHERE cart_id = ?");
            $stmt->execute([$guest_cart_id]);
            return $user_cart_id;
        }
        
        // Для каждого товара из гостевой корзины
        foreach ($guest_items as $item) {
            // Проверяем, есть ли такой товар уже в пользовательской корзине
            $stmt = $pdo->prepare("
                SELECT cart_item_id, quantity 
                FROM cart_items 
                WHERE cart_id = ? AND product_id = ? AND size_id = ?
            ");
            $stmt->execute([$user_cart_id, $item['product_id'], $item['size_id']]);
            $existing_item = $stmt->fetch();
            
            if ($existing_item) {
                // Объединяем количества
                $new_quantity = $existing_item['quantity'] + $item['quantity'];
                
                // Проверяем, не превышает ли доступное количество
                if ($item['available_quantity'] < $new_quantity) {
                    $new_quantity = $item['available_quantity'];
                }
                
                // Обновляем количество в пользовательской корзине
                $stmt = $pdo->prepare("
                    UPDATE cart_items 
                    SET quantity = ? 
                    WHERE cart_item_id = ?
                ");
                $stmt->execute([$new_quantity, $existing_item['cart_item_id']]);
            } else {
                // Проверяем доступность
                if ($item['available_quantity'] > 0) {
                    $quantity_to_add = min($item['quantity'], $item['available_quantity']);
                    
                    // Добавляем товар в пользовательскую корзину
                    $stmt = $pdo->prepare("
                        INSERT INTO cart_items (cart_id, product_id, size_id, quantity) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $user_cart_id, 
                        $item['product_id'], 
                        $item['size_id'], 
                        $quantity_to_add
                    ]);
                }
            }
        }
        
        // Удаляем товары из гостевой корзины
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_id = ?");
        $stmt->execute([$guest_cart_id]);
        
        // Удаляем саму гостевую корзину
        $stmt = $pdo->prepare("DELETE FROM carts WHERE cart_id = ?");
        $stmt->execute([$guest_cart_id]);
        
        return $user_cart_id;
        
    } catch (PDOException $e) {
        error_log("Cart merge error: " . $e->getMessage());
        // В случае ошибки возвращаем cart_id пользователя
        return $user_cart_id ?? $guest_cart_id;
    }
}