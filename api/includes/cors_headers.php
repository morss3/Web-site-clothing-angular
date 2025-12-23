<?php
// Разрешаем запросы с определенного origin
header("Access-Control-Allow-Origin: http://localhost:4200");
// Разрешаем отправку cookies/сессий
header("Access-Control-Allow-Credentials: true");
// Разрешаем методы
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
// Разрешаем заголовки
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
// Кэшируем preflight запрос на 1 час
header("Access-Control-Max-Age: 3600");

// Если это OPTIONS запрос (preflight), просто завершаем
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Устанавливаем заголовок для JSON ответов
header('Content-Type: application/json; charset=utf-8');