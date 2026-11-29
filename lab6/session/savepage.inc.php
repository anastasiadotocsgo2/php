<?php
/*
ЗАДАНИЕ 1
*/
if (session_status() === PHP_SESSION_ACTIVE) {
    $currentUrl = $_SERVER['REQUEST_URI'];
    
    if (!isset($_SESSION['visited_pages'])) {
        $_SESSION['visited_pages'] = [];
    }
    
    $_SESSION['visited_pages'][] = $currentUrl;
}
?>
