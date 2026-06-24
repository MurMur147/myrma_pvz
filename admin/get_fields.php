<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isAdmin()) {
    echo json_encode(['error' => 'Доступ запрещен']);
    exit;
}

$table = $_GET['table'] ?? '';
$id = (int)($_GET['id'] ?? 0);
$allowedTables = ['users', 'brands', 'products', 'product_variants', 'orders', 'order_items', 'reviews'];

if (!in_array($table, $allowedTables)) {
    echo json_encode(['error' => 'Недоступная таблица']);
    exit;
}

try {
    $stmt = $pdo->query("DESCRIBE $table");
    $fields = $stmt->fetchAll();
    
    $values = [];
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        $values = $stmt->fetch() ?? [];
    }
    
    echo json_encode([
        'fields' => $fields,
        'values' => $values
    ]);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Ошибка загрузки данных']);
}
?>