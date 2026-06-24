<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isAdmin() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../login.php');
}

$table = $_POST['table'] ?? '';
$id = (int)($_POST['id'] ?? 0);
$allowedTables = ['users', 'brands', 'products', 'product_variants', 'orders', 'order_items', 'reviews'];

if (!in_array($table, $allowedTables)) {
    die('Недоступная таблица');
}

try {
    $stmt = $pdo->query("DESCRIBE $table");
    $columns = $stmt->fetchAll();
} catch (PDOException $e) {
    die('Ошибка загрузки структуры таблицы');
}

$fields = [];
$params = [];

foreach ($columns as $col) {
    $field = $col['Field'];
    if ($field === 'id' || $field === 'created_at') continue;
    
    if (isset($_POST[$field])) {
        $fields[] = $field;
        $params[] = $_POST[$field];
    }
}

if (empty($fields)) {
    $_SESSION['error'] = 'Нет данных для сохранения';
    redirect("table.php?table=$table");
}

try {
    if ($id > 0) {
        $set = [];
        $updateParams = [];
        foreach ($fields as $field) {
            $set[] = "$field = ?";
        }
        $sql = "UPDATE $table SET " . implode(', ', $set) . " WHERE id = ?";
        $updateParams = array_merge($params, [$id]);
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($updateParams);
        $_SESSION['message'] = 'Запись успешно обновлена';
    } else {
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $sql = "INSERT INTO $table (" . implode(', ', $fields) . ") VALUES ($placeholders)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $_SESSION['message'] = 'Запись успешно добавлена';
    }
} catch (PDOException $e) {
    $_SESSION['error'] = 'Ошибка при сохранении: ' . $e->getMessage();
}

redirect("table.php?table=$table");
?>