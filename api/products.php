<?php
// Получение товаров с фильтрацией по категориям
require_once 'includes/cors_headers.php';
require_once 'config/config.php';
require_once 'includes/session_start.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

try {
    // Получаем параметры фильтрации
    $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
    $in_stock = isset($_GET['in_stock']) ? $_GET['in_stock'] === 'true' : false;
    $search_query = isset($_GET['search']) ? trim($_GET['search']) : null;
    
    // Базовый запрос
    $sql = "
        SELECT 
            p.product_id,
            p.category_id,
            p.name,
            p.description,
            p.price,
            p.discount_price,
            p.sku,
            p.quantity,
            p.is_active,
            p.created_at,
            c.name as category_name
        FROM products p
        JOIN categories c ON p.category_id = c.category_id
        WHERE p.is_active = 1
    ";
    
    $params = [];
    
    // Фильтр по категории
    if ($category_id) {
        // Получаем все подкатегории этой категории
        $stmt = $pdo->prepare("
            SELECT category_id 
            FROM categories 
            WHERE parent_id = ?
            UNION
            SELECT ? as category_id
        ");
        $stmt->execute([$category_id, $category_id]);
        $category_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (!empty($category_ids)) {
            $placeholders = str_repeat('?,', count($category_ids) - 1) . '?';
            $sql .= " AND p.category_id IN ($placeholders)";
            $params = array_merge($params, $category_ids);
        }
    }
    
    // Фильтр по наличию
    if ($in_stock) {
        $sql .= " AND p.quantity > 0";
    }
    
    // Поиск по названию/описанию
    if ($search_query && strlen($search_query) >= 2) {
        $search_param = "%" . $search_query . "%";
        $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.sku LIKE ?)";
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    // Сортировка по умолчанию - по названию
    $sql .= " ORDER BY p.name";
    
    // Выполняем запрос
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    
    // Для каждого товара получаем основное изображение и размеры
    foreach ($products as &$product) {
        // Основное изображение
        $stmt = $pdo->prepare("
            SELECT image_url 
            FROM product_images 
            WHERE product_id = ? AND is_main = 1 
            LIMIT 1
        ");
        $stmt->execute([$product['product_id']]);
        $image = $stmt->fetch();
        $product['main_image'] = $image['image_url'] ?? null;
        
        // Все изображения
        $stmt = $pdo->prepare("
            SELECT image_url, is_main 
            FROM product_images 
            WHERE product_id = ?
            ORDER BY sort_order, is_main DESC
        ");
        $stmt->execute([$product['product_id']]);
        $product['images'] = $stmt->fetchAll();
        
        // Размеры с количеством
        $stmt = $pdo->prepare("
            SELECT size_id, size_name, quantity 
            FROM product_sizes 
            WHERE product_id = ?
            ORDER BY size_name
        ");
        $stmt->execute([$product['product_id']]);
        $product['sizes'] = $stmt->fetchAll();
        
        // Текущая цена (со скидкой если есть)
        $product['current_price'] = $product['discount_price'] ?: $product['price'];
        
        // Флаг скидки
        $product['has_discount'] = !empty($product['discount_price']) && $product['discount_price'] < $product['price'];
    }
    
    echo json_encode([
        'success' => true,
        'products' => $products,
        'filters' => [
            'category_id' => $category_id,
            'in_stock' => $in_stock,
            'search' => $search_query
        ],
        'count' => count($products)
    ]);
    
} catch (PDOException $e) {
    error_log("Get products error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при получении товаров'
    ]);
}