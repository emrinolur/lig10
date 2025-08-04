<?php
// ÖNCE oturumu başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // ★ ÖNEMLİ: Tüm sayfalarda ilk işlem olmalı
}

$host = "localhost";
$dbname = "futbol_istatistik";
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

// Fonksiyonları sadece bir kez tanımla
if (!function_exists('getTeamName')) {
    function getTeamName($team_id) {
        global $conn;
        $stmt = $conn->prepare("SELECT name FROM teams WHERE id = ?");
        $stmt->execute([$team_id]);
        return $stmt->fetchColumn();
    }
}

if (!function_exists('getPlayerName')) {
    function getPlayerName($player_id) {
        global $conn;
        $stmt = $conn->prepare("SELECT name FROM players WHERE id = ?");
        $stmt->execute([$player_id]);
        return $stmt->fetchColumn();
    }
}

if (!function_exists('checkAdminSession')) {
    function checkAdminSession() {
        if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
            header('Location: ../login.php');
            exit;
        }
    }
}