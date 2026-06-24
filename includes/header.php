<?php
require_once __DIR__ . '/functions.php';

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Myrma — Пункт выдачи заказов</title>
    <link href="https://fonts.googleapis.com/css2?family=IM+Fell+Great+Primer+SC&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/myrma_pvz/assets/css/style.css">
    <style>
        /* СТРОГОЕ ОГРАНИЧЕНИЕ РАЗМЕРА ЛОГОТИПА */
        .logo-icon {
            width: 48px !important;
            height: 48px !important;
            min-width: 48px !important;
            max-width: 48px !important;
            min-height: 48px !important;
            max-height: 48px !important;
            border-radius: 10px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            overflow: hidden !important;
            flex-shrink: 0 !important;
            background: #FFFFFF !important;
        }
        .logo-icon img {
            width: 100% !important;
            height: 100% !important;
            object-fit: contain !important;
            max-width: 48px !important;
            max-height: 48px !important;
        }
        .logo {
            display: flex !important;
            align-items: center !important;
            gap: 14px !important;
            text-decoration: none !important;
            flex-shrink: 0 !important;
        }
        .logo-text .brand {
            font-size: 24px !important;
            font-weight: 700 !important;
            color: #A67C4E !important;
            letter-spacing: 1.5px !important;
        }
        .logo-text .sub {
            font-size: 11px !important;
            color: #B8946A !important;
            letter-spacing: 2px !important;
            font-weight: 400 !important;
            text-transform: uppercase !important;
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-content">
            <a href="/myrma_pvz/index.php" class="logo">
                <div class="logo-icon">
                    <img src="/myrma_pvz/assets/images/logo.png" alt="Myrma">
                </div>
                <div class="logo-text">
                    <span class="brand">Myrma</span>
                    <span class="sub">пункт выдачи</span>
                </div>
            </a>
            <nav>
                <ul>
                    <li><a href="/myrma_pvz/index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Главная</a></li>
                    <li><a href="/myrma_pvz/brands.php" class="<?= $current_page == 'brands.php' ? 'active' : '' ?>">Бренды</a></li>
                    <li><a href="/myrma_pvz/reviews.php" class="<?= $current_page == 'reviews.php' ? 'active' : '' ?>">Отзывы</a></li>
                    <li><a href="/myrma_pvz/contacts.php" class="<?= $current_page == 'contacts.php' ? 'active' : '' ?>">Контакты</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="/myrma_pvz/cabinet.php" class="<?= $current_page == 'cabinet.php' ? 'active' : '' ?>">Кабинет</a></li>
                        <?php if (isAdmin()): ?>
                            <li><a href="/myrma_pvz/admin/index.php">Администрирование</a></li>
                        <?php endif; ?>
                        <li><a href="/myrma_pvz/logout.php" style="color:#E67E22;">Выход</a></li>
                    <?php else: ?>
                        <li><a href="/myrma_pvz/login.php" class="btn btn-sm">Войти</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>