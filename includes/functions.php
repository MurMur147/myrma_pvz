<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'administrator';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function validatePhone($phone) {
    return preg_match('/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/', $phone);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function getStatusText($status) {
    $statuses = [
        'waiting' => 'Ожидает выдачи',
        'issued' => 'Выдан',
        'overdue' => 'Просрочен'
    ];
    return $statuses[$status] ?? $status;
}

function getDimensionText($dimension) {
    $dimensions = [
        'small' => 'Маленький',
        'medium' => 'Средний',
        'large' => 'Крупногабаритный'
    ];
    return $dimensions[$dimension] ?? $dimension;
}

function getStatusColor($status) {
    $colors = [
        'waiting' => '#ECD198',
        'issued' => '#D6A53C',
        'overdue' => '#FF870E'
    ];
    return $colors[$status] ?? '#CCB294';
}
?>