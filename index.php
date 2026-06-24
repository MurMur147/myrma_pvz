<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

try {
    $stmt = $pdo->query("
        SELECT p.*, b.name as brand_name 
        FROM products p 
        JOIN brands b ON p.brand_id = b.id 
        ORDER BY p.id DESC 
        LIMIT 10
    ");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Добро пожаловать в Myrma</h1>
        <p class="page-subtitle">Ваш надёжный пункт выдачи заказов</p>
        <div class="page-title-underline"></div>
    </div>
    
    <?php if (empty($products)): ?>
        <div class="card text-center" style="padding:48px 32px;">
            <p style="color:#7A7A7A; font-size:18px;">В каталоге пока нет товаров</p>
            <?php if (isAdmin()): ?>
                <a href="/myrma_pvz/admin/table.php?table=products" class="btn mt-16">Добавить товары</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $index => $product): ?>
                <div class="product-card fade-in" style="animation-delay: <?= $index * 0.08 ?>s;">
                    <div class="card">
                        <div class="product-image">
                            <?php if ($product['image_path']): ?>
                                <img src="/myrma_pvz<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php else: ?>
                                <span class="no-image">Нет изображения</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p class="brand"><?= htmlspecialchars($product['brand_name']) ?></p>
                            <p class="description"><?= htmlspecialchars(substr($product['description'] ?? '', 0, 85)) ?>…</p>
                            <button class="btn btn-sm" onclick="showProductDetails(<?= $product['id'] ?>)">Подробнее</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Модальное окно -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <button class="close-modal" onclick="closeModal('productModal')">&#215;</button>
        <div id="productDetails">
            <p style="color:#7A7A7A; text-align:center; padding:20px;">Загрузка…</p>
        </div>
    </div>
</div>

<script>
function showProductDetails(productId) {
    const modal = document.getElementById('productModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    fetch(`/myrma_pvz/api/product.php?id=${productId}`)
        .then(response => response.json())
        .then(data => {
            const details = document.getElementById('productDetails');
            if (data.error) {
                details.innerHTML = `<p style="color:#E67E22;">${data.error}</p>`;
                return;
            }
            
            let variantsHtml = '';
            if (data.variants && data.variants.length > 0) {
                variantsHtml = `
                    <h3 style="color:#A67C4E; margin-top:20px; font-size:18px;">Варианты товара</h3>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Размер</th>
                                    <th>Цвет</th>
                                    <th>Цена</th>
                                    <th>Наличие</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.variants.map(v => `
                                    <tr>
                                        <td>${v.size || '—'}</td>
                                        <td>${v.color || '—'}</td>
                                        <td><strong>${Number(v.price).toLocaleString()} ₽</strong></td>
                                        <td>${v.stock_quantity}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `;
            }
            
            details.innerHTML = `
                <h2>${data.name}</h2>
                <p class="modal-meta">Бренд: <strong>${data.brand}</strong></p>
                <p style="color:#4A4A4A; line-height:1.8;">${data.description || 'Описание отсутствует'}</p>
                ${variantsHtml}
            `;
        })
        .catch(() => {
            document.getElementById('productDetails').innerHTML = '<p style="color:#E67E22;">Ошибка загрузки данных</p>';
        });
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto';
}

document.getElementById('productModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal('productModal');
});
</script>

<?php require_once 'includes/footer.php'; ?>