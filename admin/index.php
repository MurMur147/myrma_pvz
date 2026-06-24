<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isAdmin()) {
    redirect('../login.php');
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
    $totalOrders = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $totalUsers = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reviews");
    $totalReviews = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'");
    $pendingReviews = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status");
    $ordersByStatus = $stmt->fetchAll();
} catch (PDOException $e) {
    $totalOrders = $totalUsers = $totalReviews = $pendingReviews = 0;
    $ordersByStatus = [];
}

require_once '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Администрирование</h1>
        <p class="page-subtitle">Управление системой Myrma</p>
        <div class="page-title-underline"></div>
    </div>
    
    <div class="stats-grid">
        <div class="card stat-card">
            <div class="stat-number"><?= $totalOrders ?></div>
            <h3>Заказов</h3>
        </div>
        <div class="card stat-card">
            <div class="stat-number"><?= $totalUsers ?></div>
            <h3>Пользователей</h3>
        </div>
        <div class="card stat-card" style="border-color: <?= $pendingReviews > 0 ? '#E67E22' : '#E8DDD0' ?>;">
            <div class="stat-number" style="color: <?= $pendingReviews > 0 ? '#E67E22' : '#A67C4E' ?>;"><?= $totalReviews ?></div>
            <h3>Отзывов</h3>
            <?php if ($pendingReviews > 0): ?>
                <small style="color:#E67E22; display:block; margin-top:4px; font-weight:600;">
                    На модерации: <?= $pendingReviews ?>
                    <a href="/myrma_pvz/admin/reviews.php" style="color:#E67E22; text-decoration:underline; margin-left:8px;">Проверить →</a>
                </small>
            <?php else: ?>
                <small style="color:#7A7A7A; display:block; margin-top:4px;">Все отзывы одобрены</small>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card">
        <h2 style="font-size:18px; margin-bottom:16px;">Статусы заказов</h2>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Статус</th><th>Количество</th></tr></thead>
                <tbody>
                    <?php foreach ($ordersByStatus as $status): ?>
                        <tr>
                            <td><?= getStatusText($status['status']) ?></td>
                            <td><strong><?= $status['count'] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin-top:24px;">
        <a href="table.php?table=orders" class="card" style="display:block; text-decoration:none; color:inherit; text-align:center; padding:20px 16px;">
            <div style="font-size:28px; color:#B8946A;"></div>
            <h3 style="color:#A67C4E; font-size:15px; margin-top:4px;">Заказы</h3>
        </a>
        <a href="table.php?table=products" class="card" style="display:block; text-decoration:none; color:inherit; text-align:center; padding:20px 16px;">
            <div style="font-size:28px; color:#B8946A;"></div>
            <h3 style="color:#A67C4E; font-size:15px; margin-top:4px;">Товары</h3>
        </a>
        <a href="table.php?table=brands" class="card" style="display:block; text-decoration:none; color:inherit; text-align:center; padding:20px 16px;">
            <div style="font-size:28px; color:#B8946A;"></div>
            <h3 style="color:#A67C4E; font-size:15px; margin-top:4px;">Бренды</h3>
        </a>
        <a href="table.php?table=users" class="card" style="display:block; text-decoration:none; color:inherit; text-align:center; padding:20px 16px;">
            <div style="font-size:28px; color:#B8946A;"></div>
            <h3 style="color:#A67C4E; font-size:15px; margin-top:4px;">Пользователи</h3>
        </a>
        <a href="reviews.php" class="card" style="display:block; text-decoration:none; color:inherit; text-align:center; padding:20px 16px; <?= $pendingReviews > 0 ? 'border-color:#E67E22;' : '' ?>">
            <div style="font-size:28px; color:#B8946A;"></div>
            <h3 style="color:#A67C4E; font-size:15px; margin-top:4px;">
                Отзывы
                <?php if ($pendingReviews > 0): ?>
                    <span style="background:#E67E22; color:#fff; padding:1px 8px; border-radius:10px; font-size:11px; margin-left:4px;"><?= $pendingReviews ?></span>
                <?php endif; ?>
            </h3>
        </a>
        <a href="views.php" class="card" style="display:block; text-decoration:none; color:inherit; text-align:center; padding:20px 16px;">
            <div style="font-size:28px; color:#B8946A;"></div>
            <h3 style="color:#A67C4E; font-size:15px; margin-top:4px;">Отчёты</h3>
        </a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>