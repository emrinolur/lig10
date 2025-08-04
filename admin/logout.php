<?php
session_start();

// Tüm oturum değişkenlerini temizle
$_SESSION = [];

// Oturumu sonlandır
session_destroy();

// Çerezleri sil
setcookie(session_name(), '', time() - 3600, '/');

header('Location: login.php');
exit;
?>