<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

function getData($filename) {
    $filepath = __DIR__ . '/../admin/data/' . $filename;
    if (file_exists($filepath)) {
        return json_decode(file_get_contents($filepath), true);
    }
    return [];
}

// Для категорий
if (isset($_GET['categories'])) {
    echo json_encode(['success' => true, 'data' => getData('categories.json')]);
    exit;
}

// Для товаров
if (isset($_GET['products'])) {
    $products = getData('products.json');
    
    // Фильтрация по категории
    if (isset($_GET['category'])) {
        $products = array_filter($products, function($p) {
            return $p['category_id'] == $_GET['category'];
        });
    }
    
    echo json_encode(['success' => true, 'data' => array_values($products)]);
    exit;
}
?>