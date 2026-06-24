<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<div class="container">
    <h1 style="color: #D6A53C;">График работы</h1>
    
    <div class="card">
        <h2 style="color: #D6A53C;">Режим работы ПВЗ "Myrma"</h2>
        <table>
            <thead>
                <tr>
                    <th>День недели</th>
                    <th>Время работы</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Понедельник</td><td>10:00 - 20:00</td></tr>
                <tr><td>Вторник</td><td>10:00 - 20:00</td></tr>
                <tr><td>Среда</td><td>10:00 - 20:00</td></tr>
                <tr><td>Четверг</td><td>10:00 - 20:00</td></tr>
                <tr><td>Пятница</td><td>10:00 - 20:00</td></tr>
                <tr><td>Суббота</td><td>11:00 - 18:00</td></tr>
                <tr><td>Воскресенье</td><td>Выходной</td></tr>
            </tbody>
        </table>
    </div>
    
    <div class="card">
        <h2 style="color: #D6A53C;">Особые дни</h2>
        <ul>
            <li>Праздничные дни - выходной</li>
            <li>Предпраздничные дни - сокращенный рабочий день</li>
            <li>Информация об изменениях публикуется на сайте</li>
        </ul>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>