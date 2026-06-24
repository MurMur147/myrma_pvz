<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => 'Неверный ID товара']);
    exit;
}

$id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare("
        SELECT p.*, b.name as brand_name 
        FROM products p 
        JOIN brands b ON p.brand_id = b.id 
        WHERE p.id = ?
    ");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        echo json_encode(['error' => 'Товар не найден']);
        exit;
    }
    
    $stmt = $pdo->prepare("
        SELECT * FROM product_variants 
        WHERE product_id = ?
        ORDER BY price
    ");
    $stmt->execute([$id]);
    $variants = $stmt->fetchAll();
    
    echo json_encode([
        'id' => $product['id'],
        'name' => $product['name'],
        'description' => $product['description'] ?? '',
        'brand' => $product['brand_name'],
        'variants' => $variants
    ]);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Ошибка базы данных: ' . $e->getMessage()]);
}
?>