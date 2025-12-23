<?php
// Включаем необходимые файлы
require_once '../config/config.php';
require_once '../includes/session_start.php';
require_once '../includes/cors_headers.php';
require_once '../includes/auth_check.php';

// Разрешаем только POST запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

// Читаем входные данные
$input = json_decode(file_get_contents('php://input'), true);

// Валидация
if (empty($input['email']) || empty($input['password'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Email и пароль обязательны']);
    exit();
}

try {
    // Ищем пользователя по email
    $stmt = $pdo->prepare("
        SELECT customer_id, first_name, last_name, email, phone, password_hash 
        FROM customers 
        WHERE email = ?
    ");
    $stmt->execute([trim($input['email'])]);
    $user = $stmt->fetch();
    
    if (!$user) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Неверный email или пароль']);
        exit();
    }
    
    // Проверяем пароль
    if (!password_verify($input['password'], $user['password_hash'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Неверный email или пароль']);
        exit();
    }
    
    // Получаем текущий guest_cart_id ДО установки сессии пользователя
    $guest_cart_id = getOrCreateCartId($pdo);
    $cart_merged = false;

    // Устанавливаем сессию
    $_SESSION['customer_id'] = $user['customer_id'];
    
    // Теперь получаем новый cart_id для пользователя
    $user_cart_id = getOrCreateCartId($pdo);

    // Обновляем файл auth_check.php, если там есть функция mergeGuestCartWithUser
    // require_once '../includes/auth_check.php';

    // Если у гостя была корзина, связываем ее с пользователем
    // if (isset($_SESSION['guest_cart_id'])) {
    //     $guest_cart_id = $_SESSION['guest_cart_id'];
    //     $new_cart_id = mergeGuestCartWithUser($pdo, $guest_cart_id, $user['customer_id']);
    //     unset($_SESSION['guest_cart_id']);
    // }

    // Обновляем время последнего входа (можно добавить поле last_login в таблицу customers)
    // $pdo->prepare("UPDATE customers SET updated_at = NOW() WHERE customer_id = ?")
    //     ->execute([$user['customer_id']]);
    
    // Если guest_cart_id отличается от user_cart_id, значит была гостевая корзина
    if ($guest_cart_id !== $user_cart_id && strpos($guest_cart_id, 'guest_') === 0) {
        // Объединяем корзины
        $new_cart_id = mergeGuestCartWithUser($pdo, $guest_cart_id, $user['customer_id']);
        $cart_merged = true;
        
        // Обновляем сессию с новым cart_id
        // Можно также обновить $_SESSION, если нужно
    }
    // Возвращаем данные пользователя (без пароля)
    unset($user['password_hash']);
    
    echo json_encode([
        'success' => true,
        'message' => 'Вход выполнен успешно',
        'customer' => $user
    ]);
    
} catch (PDOException $e) {
    error_log("Login error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при входе'
    ]);
}