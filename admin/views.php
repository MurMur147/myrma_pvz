<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$view = isset($_GET['view']) ? $_GET['view'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$searchColumn = isset($_GET['search_column']) ? $_GET['search_column'] : '';

$allowedViews = [
    'view_waiting_orders' => 'Заказы ожидающие выдачи',
    'view_overdue_orders' => 'Просроченные заказы',
    'view_large_orders' => 'Крупногабаритные заказы',
    'view_client_orders' => 'Заказы по клиенту',
    'view_cell_orders' => 'Заказы по ячейке'
];

$searchableViews = ['view_client_orders', 'view_cell_orders'];
$searchColumns = [
    'view_client_orders' => [
        'client_name' => 'Имя клиента', 
        'order_number' => 'Номер заказа'
    ],
    'view_cell_orders' => [
        'cell_number' => 'Номер ячейки', 
        'client_name' => 'Имя клиента'
    ]
];

$columnLabels = [
    'id' => 'ID',
    'order_number' => 'Номер заказа',
    'client_name' => 'Клиент',
    'client_phone' => 'Телефон',
    'pickup_date' => 'Дата поступления',
    'storage_period' => 'Срок хранения',
    'storage_end_date' => 'Дата окончания хранения',
    'overdue_days' => 'Дней просрочки',
    'status' => 'Статус',
    'dimensions' => 'Габариты',
    'cell_number' => 'Ячейка',
    'created_at' => 'Дата создания',
    'employee_first_name' => 'Имя сотрудника',
    'employee_last_name' => 'Фамилия сотрудника',
    'employee_full_name' => 'Сотрудник'
];

$statusColors = [
    'Ожидает выдачи' => '#ECD198',
    'Выдан' => '#27AE60',
    'Просрочен' => '#E67E22'
];

$data = [];
$columns = [];
$error = '';

if (!empty($view) && isset($allowedViews[$view])) {
    try {
        $sql = "SELECT * FROM " . $view;
        $params = [];
        
        if (in_array($view, $searchableViews) && !empty($search) && !empty($searchColumn)) {
            $sql .= " WHERE " . $searchColumn . " LIKE ?";
            $params[] = "%" . $search . "%";
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        if (!empty($data)) {
            $columns = array_keys($data[0]);
        }
    } catch (PDOException $e) {
        $error = 'Ошибка загрузки: ' . $e->getMessage();
    }
}

require_once '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Отчёты и представления</h1>
        <p class="page-subtitle">Просмотр и анализ данных</p>
        <div class="page-title-underline"></div>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin: 20px 0;">
        <?php foreach ($allowedViews as $key => $label): ?>
            <a href="?view=<?= $key ?>" 
               class="card" 
               style="display:block; text-decoration:none; color:inherit; text-align:center; padding:16px; <?= $view === $key ? 'border-color:#E67E22; border-width:2px;' : '' ?>">
                <h3 style="color:#A67C4E; font-size:15px;"><?= $label ?></h3>
            </a>
        <?php endforeach; ?>
    </div>
    
    <?php if (!empty($view) && in_array($view, $searchableViews)): ?>
        <div class="card" style="margin-bottom:20px;">
            <form method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; padding:0; border:none; background:transparent;">
                <input type="hidden" name="view" value="<?= $view ?>">
                <div style="flex:1; min-width:150px;">
                    <label style="display:block; font-size:13px; color:#4A4A4A; margin-bottom:4px;">Искать по</label>
                    <select name="search_column" style="width:100%; padding:10px 14px; border:2px solid #E8DDD0; border-radius:8px; font-size:14px; background:#FCFBFA;">
                        <option value="">Выберите поле</option>
                        <?php foreach ($searchColumns[$view] as $col => $label): ?>
                            <option value="<?= $col ?>" <?= $searchColumn == $col ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex:2; min-width:200px;">
                    <label style="display:block; font-size:13px; color:#4A4A4A; margin-bottom:4px;">Значение</label>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                           placeholder="Введите значение..." 
                           style="width:100%; padding:10px 14px; border:2px solid #E8DDD0; border-radius:8px; font-size:14px; background:#FCFBFA;">
                </div>
                <div>
                    <button type="submit" class="btn">Найти</button>
                    <a href="?view=<?= $view ?>" class="btn btn-outline" style="margin-left:6px;">Сбросить</a>
                </div>
            </form>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($view) && isset($allowedViews[$view])): ?>
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
                <h2 style="color:#A67C4E; font-size:18px;"><?= $allowedViews[$view] ?></h2>
                <span style="color:#7A7A7A;">Записей: <?= count($data) ?></span>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php elseif (empty($data)): ?>
                <p style="color:#7A7A7A; text-align:center; padding:20px;">
                    <?= !empty($search) ? 'По вашему запросу ничего не найдено' : 'Нет данных для отображения' ?>
                </p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <?php foreach ($columns as $col): ?>
                                    <th><?= isset($columnLabels[$col]) ? $columnLabels[$col] : htmlspecialchars(str_replace('_', ' ', $col)) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <?php foreach ($columns as $col): ?>
                                        <td>
                                            <?php 
                                            $value = $row[$col] ?? '';
                                            if ($col === 'status' && isset($statusColors[$value])) {
                                                echo "<span style='color:{$statusColors[$value]}; font-weight:600;'>" . htmlspecialchars($value) . "</span>";
                                            } else {
                                                echo htmlspecialchars($value);
                                            }
                                            ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <div style="margin-top:16px;">
        <a href="/myrma_pvz/admin/index.php" class="btn btn-outline">Вернуться в админ-панель</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>