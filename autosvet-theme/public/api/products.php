<?php
require_once 'config.php';

// Получение товаров
$products = getJsonData('products.json');
$categories = getJsonData('categories.json');

// Фильтрация по категории
if (isset($_GET['category'])) {
    $products = array_filter($products, function($p) {
        return $p['category_id'] == $_GET['category'];
    });
}

// Лимит
if (isset($_GET['limit'])) {
    $products = array_slice($products, 0, intval($_GET['limit']));
}

// Популярные товары
if (isset($_GET['popular'])) {
    $products = array_slice($products, 0, 4);
}

// Наличие
if (isset($_GET['availability'])) {
    if ($_GET['availability'] === 'in_stock') {
        $products = array_filter($products, function($p) {
            return $p['quantity'] > 0;
        });
    } elseif ($_GET['availability'] === 'out_of_stock') {
        $products = array_filter($products, function($p) {
            return $p['quantity'] <= 0;
        });
    }
}

// Сортировка
if (isset($_GET['sort'])) {
    usort($products, function($a, $b) use ($_GET) {
        switch ($_GET['sort']) {
            case 'price_asc':
                return $a['price'] - $b['price'];
            case 'price_desc':
                return $b['price'] - $a['price'];
            case 'name_asc':
                return strcmp($a['name'], $b['name']);
            case 'name_desc':
                return strcmp($b['name'], $a['name']);
            default:
                return 0;
        }
    });
}

echo json_encode([
    'success' => true,
    'data' => array_values($products),
    'count' => count($products)
]);
?>