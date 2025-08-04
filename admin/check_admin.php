<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include '../config.php'; // Oturum ve veritabanı bağlantısı

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: ../login.php');
    exit;
}
?>