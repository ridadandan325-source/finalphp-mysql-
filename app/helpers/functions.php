<?php
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function formatPrice($price) {
    return number_format((float)$price, 2) . ' JOD';
}

function generateSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

function getImageUrl($url, $fallback = 'assets/images/placeholder.jpg') {
    if (empty($url)) {
        $url = $fallback;
    }
    
    // إذا كان المسار يحتوي على http أو https، إرجاعه كما هو
    if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
        return $url;
    }
    
    // إذا كان المسار يبدأ بـ /، إضافة BASE_URL
    if (strpos($url, '/') === 0) {
        return (defined('BASE_URL') ? BASE_URL : '') . $url;
    }
    
    // إذا كان المسار نسبي، إضافة BASE_URL
    return (defined('BASE_URL') ? BASE_URL . '/' : '') . ltrim($url, '/');
}

function getCartCount() {
    if (!isset($_SESSION[CART_SESSION_KEY])) {
        return 0;
    }
    $count = 0;
    foreach ($_SESSION[CART_SESSION_KEY] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function getCartTotal() {
    if (!isset($_SESSION[CART_SESSION_KEY])) {
        return 0;
    }
    $total = 0;
    foreach ($_SESSION[CART_SESSION_KEY] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(getBaseUrl() . '/login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect(getBaseUrl() . '/');
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    require_once __DIR__ . '/../Models/User.php';
    $userModel = new User();
    return $userModel->getById($_SESSION['user_id']);
}

function getBaseUrl() {
    return defined('BASE_URL') ? BASE_URL : '';
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' minutes ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours ago';
    } elseif ($diff < 2592000) {
        return floor($diff / 86400) . ' days ago';
    } else {
        return date('M d, Y', $timestamp);
    }
}

