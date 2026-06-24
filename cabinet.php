<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';

$userName = $_SESSION['first_name'] . ' ' . $_SESSION['last_name'];
$userRole = $_SESSION['role'];
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Личный кабинет</h1>
        <p class="page-subtitle">Управление заказами и профилем</p>
        <div class="page-title-underline"></div>
    </div>
    
    <div class="card flex-between">
        <div>
            <h2 style="color:#A67C4E; font-size:20px; margin-bottom:2px;">Здравствуйте, <?= htmlspecialchars($userName) ?></h2>
            <p style="color:#7A7A7A;">Роль: <strong style="color:#A67C4E;"><?= $userRole === 'administrator' ? 'Администратор' : 'Сотрудник' ?></strong></p>
        </div>
        <a href="logout.php" class="btn btn-outline btn-sm">Выйти</a>
    </div>
    
    <div class="card">
        <h2 style="color:#A67C4E; font-size:20px; margin-bottom:4px;">Мои заказы</h2>
        <p class="text-muted" style="font-size:14px; margin-bottom:16px;">Фильтрация и поиск заказов</p>
        
        <div class="filters">
            <button class="btn filter-btn active" data-filter="all">Все</button>
            <button class="btn filter-btn" data-filter="waiting">Ожидают выдачи</button>
            <button class="btn filter-btn" data-filter="overdue">Просроченные</button>
            <button class="btn filter-btn" data-filter="large">Крупногабаритные</button>
        </div>
        
        <div id="orders-container" style="min-height:80px;">
            <p style="color:#7A7A7A; text-align:center; padding:24px 0;">Загрузка заказов…</p>
        </div>
    </div>
</div>

<script src="/myrma_pvz/assets/js/cabinet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadOrders('all');
    });
</script>

<?php require_once 'includes/footer.php'; ?>