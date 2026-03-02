<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin';
}

function isUser() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'user';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatPrice($price) {
    return "$" . number_format($price, 2);
}

function formatArea($area) {
    return number_format($area, 0) . " sq ft";
}

function getPropertyTypeIcon($type) {
    $icons = [
        'House' => '🏠',
        'Apartment' => '🏢',
        'Villa' => '🏰',
        'Commercial' => '🏬',
        'Land' => '🌳'
    ];
    return $icons[$type] ?? '🏠';
}

function getStatusBadge($status) {
    $badges = [
        'For Sale' => '<span class="badge badge-success">For Sale</span>',
        'For Rent' => '<span class="badge badge-info">For Rent</span>',
        'Sold' => '<span class="badge badge-secondary">Sold</span>',
        'Rented' => '<span class="badge badge-warning">Rented</span>'
    ];
    return $badges[$status] ?? $status;
}
?>
