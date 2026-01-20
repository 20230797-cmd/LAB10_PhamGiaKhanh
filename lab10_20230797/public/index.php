<?php
// Load các file Core bắt buộc
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Router.php';

// Khởi chạy Router
$router = new Router();
$router->run();