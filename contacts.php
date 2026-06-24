<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Контакты</h1>
        <p class="page-subtitle">Наши пункты выдачи заказов</p>
        <div class="page-title-underline"></div>
    </div>
    
    <div class="card" style="padding:16px;">
        <h2 style="color:#A67C4E; font-size:18px; margin-bottom:12px;">Все пункты выдачи</h2>
        <div id="map" class="map-container"></div>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-top: 24px;">
        
        <div class="card" style="border-left: 4px solid #D6A53C;">
            <h3 style="color:#D6A53C; font-size:17px; margin-bottom:4px;">ПВЗ Myrma Центральный</h3>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                г. Москва, ул. Тверская, д. 15
            </p>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                +7 (999) 000-00-01
            </p>
            <p style="color:#7A7A7A; font-size:13px; margin:4px 0;">
                Пн–Пт: 10:00–20:00, Сб: 11:00–18:00
            </p>
        </div>
        
        <div class="card" style="border-left: 4px solid #ECD198;">
            <h3 style="color:#D6A53C; font-size:17px; margin-bottom:4px;">ПВЗ Myrma Северный</h3>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                г. Москва, ул. Ленинградское шоссе, д. 45
            </p>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                +7 (999) 000-00-02
            </p>
            <p style="color:#7A7A7A; font-size:13px; margin:4px 0;">
                Пн–Пт: 09:00–21:00, Сб: 10:00–19:00
            </p>
        </div>
        
        <div class="card" style="border-left: 4px solid #E67E22;">
            <h3 style="color:#D6A53C; font-size:17px; margin-bottom:4px;">ПВЗ Myrma Южный</h3>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                г. Москва, ул. Варшавское шоссе, д. 28
            </p>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                +7 (999) 000-00-03
            </p>
            <p style="color:#7A7A7A; font-size:13px; margin:4px 0;">
                Пн–Пт: 10:00–20:00, Сб: 11:00–18:00
            </p>
        </div>
        
        <div class="card" style="border-left: 4px solid #A67C4E;">
            <h3 style="color:#D6A53C; font-size:17px; margin-bottom:4px;">ПВЗ Myrma Восточный</h3>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                г. Москва, ул. Щёлковское шоссе, д. 12
            </p>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                +7 (999) 000-00-04
            </p>
            <p style="color:#7A7A7A; font-size:13px; margin:4px 0;">
                Пн–Пт: 10:00–19:00, Сб: 11:00–17:00
            </p>
        </div>
        
        <div class="card" style="border-left: 4px solid #B8946A;">
            <h3 style="color:#D6A53C; font-size:17px; margin-bottom:4px;">ПВЗ Myrma Западный</h3>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                г. Москва, ул. Рублёвское шоссе, д. 8
            </p>
            <p style="color:#4A4A4A; font-size:14px; margin:4px 0;">
                +7 (999) 000-00-05
            </p>
            <p style="color:#7A7A7A; font-size:13px; margin:4px 0;">
                Пн–Пт: 10:00–21:00, Сб: 10:00–18:00
            </p>
        </div>
        
    </div>
</div>

<script src="https://api-maps.yandex.ru/2.1/?apikey=fe88e5a8-71c2-425b-9f22-26fda9ed52f8&lang=ru_RU"></script>
<script src="/myrma_pvz/assets/js/map.js"></script>
<script>
    ymaps.ready(initMap);
</script>

<?php require_once 'includes/footer.php'; ?>