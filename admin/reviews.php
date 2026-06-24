<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$action = $_GET['action'] ?? '';
$reviewId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'approve' && $reviewId) {
    try {
        $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
        $stmt->execute([$reviewId]);
        $_SESSION['message'] = 'Отзыв успешно одобрен и опубликован';
        redirect('reviews.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Ошибка при одобрении отзыва';
    }
}

if ($action === 'reject' && $reviewId) {
    try {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$reviewId]);
        $_SESSION['message'] = 'Отзыв отклонён и удалён';
        redirect('reviews.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Ошибка при удалении отзыва';
    }
}

try {
    $stmt = $pdo->query("
        SELECT r.*, u.first_name, u.last_name, u.email 
        FROM reviews r 
        LEFT JOIN users u ON r.user_id = u.id 
        WHERE r.status = 'pending' 
        ORDER BY r.created_at DESC
    ");
    $pendingReviews = $stmt->fetchAll();
    
    $stmt = $pdo->query("
        SELECT r.*, u.first_name, u.last_name, u.email 
        FROM reviews r 
        LEFT JOIN users u ON r.user_id = u.id 
        WHERE r.status = 'approved' 
        ORDER BY r.created_at DESC
        LIMIT 20
    ");
    $approvedReviews = $stmt->fetchAll();
} catch (PDOException $e) {
    $pendingReviews = [];
    $approvedReviews = [];
    $_SESSION['error'] = 'Ошибка загрузки отзывов';
}

require_once '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Модерация отзывов</h1>
        <p class="page-subtitle">Управление отзывами пользователей</p>
        <div class="page-title-underline"></div>
    </div>
    
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['message']) ?></div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
            <h2 style="color:#A67C4E; font-size:20px;">На модерации</h2>
            <?php if (count($pendingReviews) > 0): ?>
                <span style="background:#E67E22; color:#fff; padding:2px 14px; border-radius:12px; font-size:14px;"><?= count($pendingReviews) ?></span>
            <?php endif; ?>
        </div>
        
        <?php if (empty($pendingReviews)): ?>
            <p style="color:#7A7A7A; padding:20px 0; text-align:center;">Нет отзывов на модерации</p>
        <?php else: ?>
            <?php foreach ($pendingReviews as $review): ?>
                <div style="border:1px solid #E8DDD0; border-radius:10px; padding:20px; margin-bottom:16px; background:#FDFCFB;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
                        <div style="flex:1;">
                            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:6px;">
                                <strong style="color:#A67C4E; font-size:17px;">
                                    <?= htmlspecialchars($review['first_name'] ?? $review['email'] ?? 'Аноним') ?>
                                    <?= htmlspecialchars($review['last_name'] ?? '') ?>
                                </strong>
                                <span style="color:#E67E22; font-size:18px; letter-spacing:2px;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?= $i <= $review['rating'] ? '★' : '☆' ?>
                                    <?php endfor; ?>
                                </span>
                                <span style="background:#E67E22; color:#fff; padding:2px 12px; border-radius:12px; font-size:12px;">На модерации</span>
                            </div>
                            <p style="color:#3A3A3A; line-height:1.7;"><?= nl2br(htmlspecialchars($review['text'])) ?></p>
                            <div style="display:flex; gap:16px; flex-wrap:wrap; margin-top:6px;">
                                <small style="color:#7A7A7A;"><?= date('d.m.Y H:i', strtotime($review['created_at'])) ?></small>
                                <?php if ($review['email']): ?>
                                    <small style="color:#7A7A7A;"><?= htmlspecialchars($review['email']) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div style="display:flex; gap:10px; flex-shrink:0;">
                            <a href="?action=approve&id=<?= $review['id'] ?>" 
                               class="btn btn-success btn-sm" 
                               onclick="return confirm('Одобрить этот отзыв? Он будет опубликован на сайте.')"
                               style="padding:8px 20px; font-size:13px;">
                                Одобрить
                            </a>
                            <a href="?action=reject&id=<?= $review['id'] ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Отклонить этот отзыв? Он будет удалён.')"
                               style="padding:8px 20px; font-size:13px;">
                                Отклонить
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
            <h2 style="color:#A67C4E; font-size:20px;">Опубликованные отзывы</h2>
            <span style="color:#7A7A7A; font-size:14px;"><?= count($approvedReviews) ?></span>
        </div>
        
        <?php if (empty($approvedReviews)): ?>
            <p style="color:#7A7A7A; padding:20px 0; text-align:center;">Нет опубликованных отзывов</p>
        <?php else: ?>
            <?php foreach ($approvedReviews as $review): ?>
                <div style="border-bottom:1px solid #F0EBE5; padding:14px 0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                    <div>
                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            <strong style="color:#A67C4E;"><?= htmlspecialchars($review['first_name'] ?? $review['email'] ?? 'Аноним') ?></strong>
                            <span style="color:#E67E22; font-size:16px; letter-spacing:1px;">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?= $i <= $review['rating'] ? '★' : '☆' ?>
                                <?php endfor; ?>
                            </span>
                        </div>
                        <p style="color:#4A4A4A; margin-top:4px; font-size:14px;"><?= htmlspecialchars(substr($review['text'], 0, 120)) ?>…</p>
                        <small style="color:#7A7A7A; font-size:12px;"><?= date('d.m.Y', strtotime($review['created_at'])) ?></small>
                    </div>
                    <a href="?action=delete&id=<?= $review['id'] ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('Удалить этот отзыв?')"
                       style="padding:4px 14px; font-size:12px;">
                        Удалить
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:16px;">
        <a href="/myrma_pvz/admin/index.php" class="btn btn-outline">Вернуться в админ-панель</a>
        <a href="/myrma_pvz/reviews.php" class="btn">Посмотреть отзывы на сайте</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>