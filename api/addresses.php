<?php
// API для управления адресами доставки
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

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Получение всех адресов пользователя
        getAddresses($pdo, $customer_id);
        break;
        
    case 'POST':
        // Добавление нового адреса
        addAddress($pdo, $customer_id);
        break;
        
    case 'PUT':
        // Обновление адреса
        updateAddress($pdo, $customer_id);
        break;
        
    case 'DELETE':
        // Удаление адреса
        deleteAddress($pdo, $customer_id);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
}

// Функция получения адресов
function getAddresses($pdo, $customer_id) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                address_id,
                country,
                city,
                street,
                house_number,
                apartment,
                postal_code,
                is_default
            FROM customer_addresses
            WHERE customer_id = ?
            ORDER BY is_default DESC, address_id DESC
        ");
        
        $stmt->execute([$customer_id]);
        $addresses = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'addresses' => $addresses
        ]);
        
    } catch (PDOException $e) {
        error_log("Get addresses error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Ошибка при получении адресов']);
    }
}

// Функция добавления адреса
function addAddress($pdo, $customer_id) {
    try {
        // Читаем входные данные
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Валидация обязательных полей
        $required_fields = ['country', 'city', 'street', 'house_number'];
        foreach ($required_fields as $field) {
            if (empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => "Поле $field обязательно"]);
                exit();
            }
        }
        
        // Если это первый адрес или указан как адрес по умолчанию
        $is_default = isset($input['is_default']) ? (bool)$input['is_default'] : false;
        
        // Если адрес помечен как default, сбрасываем все остальные default
        if ($is_default) {
            $stmt = $pdo->prepare("
                UPDATE customer_addresses 
                SET is_default = 0 
                WHERE customer_id = ?
            ");
            $stmt->execute([$customer_id]);
        } else {
            // Проверяем, есть ли у пользователя адреса
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM customer_addresses WHERE customer_id = ?");
            $stmt->execute([$customer_id]);
            $result = $stmt->fetch();
            
            // Если это первый адрес, делаем его default
            if ($result['count'] == 0) {
                $is_default = true;
            }
        }
        
        // Добавляем адрес
        $stmt = $pdo->prepare("
            INSERT INTO customer_addresses 
            (customer_id, country, city, street, house_number, apartment, postal_code, is_default) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $customer_id,
            trim($input['country']),
            trim($input['city']),
            trim($input['street']),
            trim($input['house_number']),
            isset($input['apartment']) ? trim($input['apartment']) : null,
            isset($input['postal_code']) ? trim($input['postal_code']) : null,
            $is_default ? 1 : 0
        ]);
        
        $address_id = $pdo->lastInsertId();
        
        // Получаем созданный адрес
        $stmt = $pdo->prepare("SELECT * FROM customer_addresses WHERE address_id = ?");
        $stmt->execute([$address_id]);
        $address = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'message' => 'Адрес добавлен',
            'address' => $address
        ]);
        
    } catch (PDOException $e) {
        error_log("Add address error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Ошибка при добавлении адреса']);
    }
}

// Функция обновления адреса
function updateAddress($pdo, $customer_id) {
    try {
        // Читаем входные данные
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['address_id']) || $input['address_id'] <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Не указан address_id']);
            exit();
        }
        
        $address_id = (int)$input['address_id'];
        
        // Проверяем, принадлежит ли адрес пользователю
        $stmt = $pdo->prepare("SELECT address_id FROM customer_addresses WHERE address_id = ? AND customer_id = ?");
        $stmt->execute([$address_id, $customer_id]);
        
        if ($stmt->rowCount() == 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Адрес не найден']);
            exit();
        }
        
        // Подготавливаем данные для обновления
        $fields = [];
        $params = [];
        
        $updatable_fields = ['country', 'city', 'street', 'house_number', 'apartment', 'postal_code', 'is_default'];
        
        foreach ($updatable_fields as $field) {
            if (isset($input[$field])) {
                // Для булевого поля is_default
                if ($field === 'is_default') {
                    $value = $input[$field] ? 1 : 0;
                    
                    // Если делаем адрес default, сбрасываем все остальные
                    if ($value) {
                        $stmt = $pdo->prepare("
                            UPDATE customer_addresses 
                            SET is_default = 0 
                            WHERE customer_id = ? AND address_id != ?
                        ");
                        $stmt->execute([$customer_id, $address_id]);
                    }
                } else {
                    $value = trim($input[$field]);
                }
                
                $fields[] = "$field = ?";
                $params[] = $value;
            }
        }
        
        if (empty($fields)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Нет данных для обновления']);
            exit();
        }
        
        // Добавляем address_id в конец параметров
        $params[] = $address_id;
        $params[] = $customer_id;
        
        // Обновляем адрес
        $sql = "UPDATE customer_addresses SET " . implode(', ', $fields) . " WHERE address_id = ? AND customer_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        // Получаем обновленный адрес
        $stmt = $pdo->prepare("SELECT * FROM customer_addresses WHERE address_id = ?");
        $stmt->execute([$address_id]);
        $address = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'message' => 'Адрес обновлен',
            'address' => $address
        ]);
        
    } catch (PDOException $e) {
        error_log("Update address error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Ошибка при обновлении адреса']);
    }
}

// Функция удаления адреса
function deleteAddress($pdo, $customer_id) {
    try {
        // Получаем address_id из параметров или тела запроса
        if (!empty($_GET['address_id'])) {
            $address_id = (int)$_GET['address_id'];
        } else {
            $input = json_decode(file_get_contents('php://input'), true);
            $address_id = isset($input['address_id']) ? (int)$input['address_id'] : 0;
        }
        
        if ($address_id <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Не указан address_id']);
            exit();
        }
        
        // Проверяем, принадлежит ли адрес пользователю
        $stmt = $pdo->prepare("SELECT address_id, is_default FROM customer_addresses WHERE address_id = ? AND customer_id = ?");
        $stmt->execute([$address_id, $customer_id]);
        $address = $stmt->fetch();
        
        if (!$address) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Адрес не найден']);
            exit();
        }
        
        // Удаляем адрес
        $stmt = $pdo->prepare("DELETE FROM customer_addresses WHERE address_id = ? AND customer_id = ?");
        $stmt->execute([$address_id, $customer_id]);
        
        // Если удалили адрес по умолчанию, назначаем новый (первый из оставшихся)
        if ($address['is_default']) {
            $stmt = $pdo->prepare("
                SELECT address_id 
                FROM customer_addresses 
                WHERE customer_id = ? 
                ORDER BY address_id 
                LIMIT 1
            ");
            $stmt->execute([$customer_id]);
            $new_default = $stmt->fetch();
            
            if ($new_default) {
                $stmt = $pdo->prepare("
                    UPDATE customer_addresses 
                    SET is_default = 1 
                    WHERE address_id = ?
                ");
                $stmt->execute([$new_default['address_id']]);
            }
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Адрес удален'
        ]);
        
    } catch (PDOException $e) {
        error_log("Delete address error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Ошибка при удалении адреса']);
    }
}