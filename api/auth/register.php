<?php
// // Включаем необходимые файлы
// require_once '../includes/cors_headers.php';
// require_once '../config/config.php';
// require_once '../includes/session_start.php';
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

// Валидация обязательных полей
$required_fields = ['first_name', 'last_name', 'email', 'password'];
foreach ($required_fields as $field) {
    if (empty($input[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => "Поле $field обязательно"]);
        exit();
    }
}

// Проверка email
if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Неверный формат email']);
    exit();
}

// Проверка длины пароля
if (strlen($input['password']) < 6) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Пароль должен быть не менее 6 символов']);
    exit();
}

try {
    // Проверяем, существует ли email
    $stmt = $pdo->prepare("SELECT customer_id FROM customers WHERE email = ?");
    $stmt->execute([$input['email']]);
    
    if ($stmt->rowCount() > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'error' => 'Email уже зарегистрирован']);
        exit();
    }
    
    // Получаем текущий guest_cart_id ДО регистрации
    $guest_cart_id = getOrCreateCartId($pdo);
    $cart_merged = false;
    // Хэшируем пароль
    $password_hash = password_hash($input['password'], PASSWORD_DEFAULT);
    
    // Подготавливаем данные
    $first_name = trim($input['first_name']);
    $last_name = trim($input['last_name']);
    $email = trim($input['email']);
    $phone = isset($input['phone']) ? trim($input['phone']) : null;
    
    // Создаем пользователя
    $stmt = $pdo->prepare("
        INSERT INTO customers 
        (first_name, last_name, email, phone, password_hash) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([$first_name, $last_name, $email, $phone, $password_hash]);
    
    $customer_id = $pdo->lastInsertId();
    
    // Автоматически авторизуем пользователя после регистрации
    $_SESSION['customer_id'] = $customer_id;
    
    // Получаем новый cart_id для пользователя
    $user_cart_id = getOrCreateCartId($pdo);

    // Объединяем корзины
    if ($guest_cart_id !== $user_cart_id && strpos($guest_cart_id, 'guest_') === 0) {
        $new_cart_id = mergeGuestCartWithUser($pdo, $guest_cart_id, $customer_id);
        $cart_merged = true;
    }
    // Возвращаем успешный ответ
    echo json_encode([
        'success' => true,
        'message' => 'Регистрация успешна',
        'customer' => [
            'customer_id' => $customer_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Registration error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при регистрации'
    ]);
}