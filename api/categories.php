<?php
// Получение всех категорий
require_once 'includes/cors_headers.php';
require_once 'config/config.php';
require_once 'includes/session_start.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешен']);
    exit();
}

try {
    // Получаем все категории
    $stmt = $pdo->prepare("
        SELECT 
            category_id,
            name,
            parent_id,
            description,
            image
        FROM categories
        WHERE parent_id IS NULL
        ORDER BY name
    ");
    
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    // Получаем подкатегории для каждой категории
    foreach ($categories as &$category) {
        $stmt = $pdo->prepare("
            SELECT 
                category_id,
                name,
                description,
                image
            FROM categories
            WHERE parent_id = ?
            ORDER BY name
        ");
        
        $stmt->execute([$category['category_id']]);
        $subcategories = $stmt->fetchAll();
        
        $category['subcategories'] = $subcategories;
    }
    
    echo json_encode([
        'success' => true,
        'categories' => $categories
    ]);
    
} catch (PDOException $e) {
    error_log("Get categories error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Ошибка при получении категорий'
    ]);
}