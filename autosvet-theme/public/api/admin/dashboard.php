<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

// Обработка действий
switch($action) {
    case 'delete_product':
        deleteProduct($id);
        break;
    case 'delete_category':
        deleteCategory($id);
        break;
    case 'delete_order':
        deleteOrder($id);
        break;
}

// Функции для работы с данными
function deleteProduct($id) {
    $products = getData('products.json');
    foreach ($products as $key => $product) {
        if ($product['id'] == $id) {
            unset($products[$key]);
            break;
        }
    }
    saveData('products.json', array_values($products));
    header('Location: ?page=products');
    exit;
}

function deleteCategory($id) {
    $categories = getData('categories.json');
    foreach ($categories as $key => $category) {
        if ($category['id'] == $id) {
            unset($categories[$key]);
            break;
        }
    }
    saveData('categories.json', array_values($categories));
    header('Location: ?page=categories');
    exit;
}

function deleteOrder($id) {
    $orders = getData('orders.json');
    foreach ($orders as $key => $order) {
        if ($order['id'] == $id) {
            unset($orders[$key]);
            break;
        }
    }
    saveData('orders.json', array_values($orders));
    header('Location: ?page=orders');
    exit;
}

// Получение статистики
$products = getData('products.json');
$categories = getData('categories.json');
$orders = getData('orders.json');

$stats = [
    'products_count' => count($products),
    'categories_count' => count($categories),
    'orders_count' => count($orders),
    'orders_pending' => count(array_filter($orders, fn($o) => $o['status'] === 'pending')),
    'orders_completed' => count(array_filter($orders, fn($o) => $o['status'] === 'completed')),
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | АвтоСвет и Точка</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <!-- Сайдбар -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2>Админ-панель</h2>
                <p>АвтоСвет и Точка</p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Дашборд
                </a>
                <a href="?page=products" class="<?= $page === 'products' ? 'active' : '' ?>">
                    <i class="fas fa-box"></i> Товары
                </a>
                <a href="?page=categories" class="<?= $page === 'categories' ? 'active' : '' ?>">
                    <i class="fas fa-folder"></i> Категории
                </a>
                <a href="?page=orders" class="<?= $page === 'orders' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Заказы
                </a>
                <a href="?page=settings" class="<?= $page === 'settings' ? 'active' : '' ?>">
                    <i class="fas fa-cog"></i> Настройки
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Выйти
                </a>
            </div>
        </aside>
        
        <!-- Основной контент -->
        <main class="admin-content">
            <!-- Хедер -->
            <header class="admin-header">
                <h1>
                    <?php 
                    switch($page) {
                        case 'dashboard': echo 'Дашборд'; break;
                        case 'products': echo 'Управление товарами'; break;
                        case 'categories': echo 'Управление категориями'; break;
                        case 'orders': echo 'Управление заказами'; break;
                        case 'settings': echo 'Настройки'; break;
                        default: echo 'Панель управления';
                    }
                    ?>
                </h1>
                <div class="user-info">
                    <span>Администратор</span>
                    <i class="fas fa-user-circle"></i>
                </div>
            </header>
            
            <!-- Контент страницы -->
            <div class="content-wrapper">
                <?php
                switch($page) {
                    case 'dashboard':
                        include 'pages/dashboard.php';
                        break;
                    case 'products':
                        include 'pages/products.php';
                        break;
                    case 'categories':
                        include 'pages/categories.php';
                        break;
                    case 'orders':
                        include 'pages/orders.php';
                        break;
                    case 'settings':
                        include 'pages/settings.php';
                        break;
                    default:
                        include 'pages/dashboard.php';
                }
                ?>
            </div>
        </main>
    </div>
    
    <script src="js/admin.js"></script>
</body>
</html>