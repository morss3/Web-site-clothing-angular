<?php
// Простой тест соединения с БД и проверки API
require_once 'config/config.php';

echo json_encode([
    'success' => true,
    'message' => 'Connection successful',
    'database' => $db,
    'pdo' => get_class($pdo)
]);