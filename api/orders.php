<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Требуется авторизация']);
    exit;
}

$userId = $_SESSION['user_id'];
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

try {
    $sql = "SELECT * FROM orders WHERE user_id = ?";
    $params = [$userId];
    
    if ($filter === 'waiting') {
        $sql .= " AND status = 'waiting'";
    } elseif ($filter === 'overdue') {
        $sql .= " AND DATE_ADD(pickup_date, INTERVAL storage_period DAY) < CURDATE() AND status != 'issued'";
    } elseif ($filter === 'large') {
        $sql .= " AND dimensions = 'large'";
    }
    
    if (!empty($search)) {
        $sql .= " AND (order_number LIKE ? OR client_name LIKE ? OR cell_number LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();
    
    echo json_encode(['orders' => $orders]);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Ошибка загрузки заказов']);
}
?>