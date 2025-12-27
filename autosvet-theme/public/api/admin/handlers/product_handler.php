<?php
require_once '../config.php';

if (!isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $products = getData('products.json');
    
    if ($action === 'add') {
        $newProduct = [
            'id' => time(),
            'name' => sanitize($_POST['name']),
            'description' => sanitize($_POST['description']),
            'price' => intval($_POST['price']),
            'old_price' => !empty($_POST['old_price']) ? intval($_POST['old_price']) : null,
            'category_id' => intval($_POST['category_id']),
            'quantity' => intval($_POST['quantity']),
            'image_url' => sanitize($_POST['image_url']),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $products[] = $newProduct;
        saveData('products.json', $products);
        
        header('Location: ../dashboard.php?page=products&success=1');
        exit;
    }
    
    if ($action === 'edit' && isset($_POST['id'])) {
        foreach ($products as &$product) {
            if ($product['id'] == $_POST['id']) {
                $product['name'] = sanitize($_POST['name']);
                $product['description'] = sanitize($_POST['description']);
                $product['price'] = intval($_POST['price']);
                $product['old_price'] = !empty($_POST['old_price']) ? intval($_POST['old_price']) : null;
                $product['category_id'] = intval($_POST['category_id']);
                $product['quantity'] = intval($_POST['quantity']);
                $product['image_url'] = sanitize($_POST['image_url']);
                $product['updated_at'] = date('Y-m-d H:i:s');
                break;
            }
        }
        
        saveData('products.json', $products);
        header('Location: ../dashboard.php?page=products&success=1');
        exit;
    }
}

header('Location: ../dashboard.php?page=products');
?>