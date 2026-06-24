<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $text = trim($_POST['text'] ?? '');
    $rating = (int)($_POST['rating'] ?? 0);
    
    if (empty($name) || empty($email) || empty($text) || $rating < 1 || $rating > 5) {
        $error = 'Пожалуйста, заполните все поля корректно';
    } elseif (!validateEmail($email)) {
        $error = 'Некорректный email';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            $userId = $user ? $user['id'] : null;
            
            $stmt = $pdo->prepare("INSERT INTO reviews (user_id, text, rating, status) VALUES (?, ?, ?, 'pending')");
            $stmt->execute([$userId, $text, $rating]);
            $success = 'Спасибо! Ваш отзыв отправлен на модерацию.';
        } catch (PDOException $e) {
            $error = 'Ошибка при сохранении отзыва';
        }
    }
}

try {
    $stmt = $pdo->query("
        SELECT r.*, u.first_name, u.last_name, u.email 
        FROM reviews r 
        LEFT JOIN users u ON r.user_id = u.id 
        WHERE r.status = 'approved' 
        ORDER BY r.created_at DESC 
        LIMIT 20
    ");
    $reviews = $stmt->fetchAll();
} catch (PDOException $e) {
    $reviews = [];
}
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Отзывы</h1>
        <p class="page-subtitle">Что говорят наши клиенты</p>
        <div class="page-title-underline"></div>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
        <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 2px solid #ECD198;">
            <img src="/myrma_pvz/assets/images/GLOBAL/KYRIER.jpg" 
                 alt="Курьерская доставка" 
                 style="width: 100%; height: 200px; object-fit: cover; display: block;">
        </div>
        <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 2px solid #ECD198;">
            <img src="/myrma_pvz/assets/images/GLOBAL/POSILKA.jpg" 
                 alt="Посылка" 
                 style="width: 100%; height: 200px; object-fit: cover; display: block;">
        </div>
        <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 2px solid #ECD198;">
            <img src="/myrma_pvz/assets/images/GLOBAL/POSILKI.jpeg" 
                 alt="Посылки" 
                 style="width: 100%; height: 200px; object-fit: cover; display: block;">
        </div>
    </div>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <?php if (empty($reviews)): ?>
        <div class="card text-center" style="padding:40px;">
            <p style="font-size:17px; color:#7A7A7A;">Пока нет отзывов. Будьте первым!</p>
        </div>
    <?php else: ?>
        <div style="display:grid; grid-template-columns:1fr; gap:16px; margin-bottom:32px;">
            <?php foreach ($reviews as $review): ?>
                <div class="card review-card">
                    <div class="review-header">
                        <span class="review-author">
                            <?= htmlspecialchars($review['first_name'] ?? $review['email'] ?? 'Аноним') ?>
                            <?= htmlspecialchars($review['last_name'] ?? '') ?>
                        </span>
                        <span class="review-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?= $i <= $review['rating'] ? '★' : '☆' ?>
                            <?php endfor; ?>
                        </span>
                    </div>
                    <p class="review-text"><?= nl2br(htmlspecialchars($review['text'])) ?></p>
                    <span class="review-date"><?= date('d.m.Y', strtotime($review['created_at'])) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <h2 style="font-size:20px; margin-bottom:16px;">Оставить отзыв</h2>
        <form method="POST">
            <div class="form-group">
                <label for="name">Ваше имя</label>
                <input type="text" id="name" name="name" required <?= isLoggedIn() ? 'value="' . htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) . '" readonly' : '' ?>>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="rating">Оценка</label>
                <select id="rating" name="rating" required>
                    <option value="">Выберите оценку</option>
                    <option value="5">5 — Отлично</option>
                    <option value="4">4 — Хорошо</option>
                    <option value="3">3 — Средне</option>
                    <option value="2">2 — Плохо</option>
                    <option value="1">1 — Ужасно</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="text">Текст отзыва</label>
                <textarea id="text" name="text" required placeholder="Расскажите о вашем опыте…"></textarea>
            </div>
            
            <button type="submit" name="submit_review" class="btn" style="width:100%; padding:14px; font-size:16px;">
                Отправить отзыв
            </button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>