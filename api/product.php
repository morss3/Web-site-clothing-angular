<?php
// Получение информации о конкретном товаре
require_once 'includes/cors_headers.php';
require_once 'config/config.php';
require_once 'includes/session_start.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

// Получаем ID товара из параметра
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Не указан ID товара']);
    exit();
}

try {
    // Получаем основную информацию о товаре
    $stmt = $pdo->prepare("
        SELECT 
            p.product_id,
            p.category_id,
            p.name,
            p.description,
            p.price,
            p.discount_price,
            p.sku,
            p.quantity,
            p.size_guide,
            p.is_active,
            p.created_at,
            c.name as category_name
        FROM products p
        JOIN categories c ON p.category_id = c.category_id
        WHERE p.product_id = ? AND p.is_active = 1
    ");
    
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Товар не найден']);
        exit();
    }
    
    // Все изображения товара
    $stmt = $pdo->prepare("
        SELECT image_id, image_url, is_main, sort_order 
        FROM product_images 
        WHERE product_id = ?
        ORDER BY sort_order, is_main DESC
    ");
    $stmt->execute([$product_id]);
    $product['images'] = $stmt->fetchAll();
    
    // Основное изображение (отдельно для удобства)
    $main_image = null;
    foreach ($product['images'] as $image) {
        if ($image['is_main']) {
            $main_image = $image['image_url'];
            break;
        }
    }
    if (!$main_image && !empty($product['images'])) {
        $main_image = $product['images'][0]['image_url'];
    }
    $product['main_image'] = $main_image;
    
    // Размеры с количеством
    $stmt = $pdo->prepare("
        SELECT size_id, size_name, quantity 
        FROM product_sizes 
        WHERE product_id = ?
        ORDER BY size_name
    ");
    $stmt->execute([$product_id]);
    $product['sizes'] = $stmt->fetchAll();
    
    // Текущая цена (со скидкой если есть)
    $product['current_price'] = $product['discount_price'] ?: $product['price'];
    
    // Флаг скидки
    $product['has_discount'] = !empty($product['discount_price']) && $product['discount_price'] < $product['price'];
    
    // Форматируем цены
    $product['price'] = (float)$product['price'];
    $product['discount_price'] = $product['discount_price'] ? (float)$product['discount_price'] : null;
    $product['current_price'] = (float)$product['current_price'];
    
    echo json_encode([
        'success' => true,
        'product' => $product
    ]);
    
} catch (PDOException $e) {
    error_log("Get product error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при получении товара'
    ]);
}