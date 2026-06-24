<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isAdmin()) {
    redirect('../login.php');
}

echo "<h1>Проверка представлений</h1>";

$views = [
    'view_waiting_orders' => 'Заказы ожидающие выдачи',
    'view_overdue_orders' => 'Просроченные заказы',
    'view_large_orders' => 'Крупногабаритные заказы',
    'view_client_orders' => 'Заказы по клиенту',
    'view_cell_orders' => 'Заказы по ячейке'
];

foreach ($views as $viewName => $viewLabel) {
    echo "<h2>$viewLabel ($viewName)</h2>";
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $viewName");
        $count = $stmt->fetch()['count'];
        echo "<p>Количество записей: <strong>$count</strong></p>";
        
        if ($count > 0) {
            $stmt = $pdo->query("SELECT * FROM $viewName LIMIT 5");
            $data = $stmt->fetchAll();
            
            echo "<table border='1' style='border-collapse:collapse; width:100%;'>";
            $columns = array_keys($data[0]);
            echo "<tr style='background:#f0f0f0;'>";
            foreach ($columns as $col) {
                echo "<th style='padding:8px;'>$col</th>";
            }
            echo "</tr>";
            foreach ($data as $row) {
                echo "<tr>";
                foreach ($columns as $col) {
                    $value = $row[$col] ?? '';
                    if ($col === 'status') {
                        $value = getStatusText($value);
                    } elseif ($col === 'dimensions') {
                        $value = getDimensionText($value);
                    }
                    echo "<td style='padding:8px;'>" . htmlspecialchars($value) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color:orange;'>Нет данных</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color:red;'>Ошибка: " . $e->getMessage() . "</p>";
    }
    echo "<hr>";
}
?>