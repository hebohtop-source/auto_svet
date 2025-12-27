<?php
require_once 'config.php';

$categories = getJsonData('categories.json');

echo json_encode([
    'success' => true,
    'data' => $categories,
    'count' => count($categories)
]);
?>