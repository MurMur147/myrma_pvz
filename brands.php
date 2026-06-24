<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$selectedBrand = isset($_GET['brand_id']) ? (int)$_GET['brand_id'] : 0;

try {
    $stmt = $pdo->query("SELECT * FROM brands ORDER BY name");
    $brands = $stmt->fetchAll();
} catch (PDOException $e) {
    $brands = [];
}

$products = [];
if ($selectedBrand) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, b.name as brand_name 
            FROM products p 
            JOIN brands b ON p.brand_id = b.id 
            WHERE p.brand_id = ?
            ORDER BY p.name
        ");
        $stmt->execute([$selectedBrand]);
        $products = $stmt->fetchAll();
    } catch (PDOException $e) {
        $products = [];
    }
}
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Бренды</h1>
        <p class="page-subtitle">Выберите бренд для просмотра товаров</p>
        <div class="page-title-underline"></div>
    </div>
    
    <div class="brands-grid">
        <?php foreach ($brands as $brand): ?>
            <a href="?brand_id=<?= $brand['id'] ?>" class="brand-card <?= $selectedBrand == $brand['id'] ? 'active' : '' ?>">
                <?php if ($brand['image_path']): ?>
                    <img src="/myrma_pvz<?= htmlspecialchars($brand['image_path']) ?>" 
                         alt="<?= htmlspecialchars($brand['name']) ?>" 
                         style="width:100%; height:150px; object-fit:contain; background:#F5F0EB; border-radius:8px; margin-bottom:10px; padding:10px;">
                <?php else: ?>
                    <div style="width:100%; height:150px; background:#F5F0EB; border-radius:8px; display:flex; align-items:center; justify-content:center; margin-bottom:10px; color:#B8946A; font-size:14px;">
                        Нет логотипа
                    </div>
                <?php endif; ?>
                <h3><?= htmlspecialchars($brand['name']) ?></h3>
                <?php if ($brand['description']): ?>
                    <p><?= htmlspecialchars(substr($brand['description'], 0, 45)) ?>…</p>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
    
    <?php if ($selectedBrand): ?>
        <div style="margin-top:36px;">
            <h2 style="color:#A67C4E; font-size:22px; margin-bottom:20px;">
                Товары бренда
            </h2>
            
            <?php if (empty($products)): ?>
                <div class="card text-center" style="padding:32px;">
                    <p style="color:#7A7A7A;">Нет товаров для этого бренда</p>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <div class="card">
                                <div class="product-image" style="height:160px;">
                                    <?php if ($product['image_path']): ?>
                                        <img src="/myrma_pvz<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                    <?php else: ?>
                                        <span class="no-image">Нет изображения</span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-body">
                                    <h3 style="font-size:16px;"><?= htmlspecialchars($product['name']) ?></h3>
                                    <p class="description" style="font-size:13px;"><?= htmlspecialchars(substr($product['description'] ?? '', 0, 70)) ?>…</p>
                                    <button class="btn btn-sm" onclick="alert('Товар добавлен в заказ (демо-режим)')">Добавить в заказ</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>