<?php
require_once 'check_admin.php';

if(!isset($_GET['id'])) {
    header('Location: players.php');
    exit;
}

$player_id = $_GET['id'];

// Oyuncuya ait maç olaylarını kontrol et
$events_count = $conn->query("SELECT COUNT(*) FROM match_events WHERE player_id = $player_id")->fetchColumn();

if($events_count > 0) {
    $_SESSION['error'] = "Bu oyuncunun maç kayıtları olduğu için silinemez!";
    header("Location: players.php");
    exit;
}

// Oyuncuyu sil
$conn->query("DELETE FROM players WHERE id = $player_id");
$_SESSION['success'] = "Oyuncu başarıyla silindi!";
header("Location: players.php");
exit;
?>