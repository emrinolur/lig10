<?php
require_once 'check_admin.php';

if(!isset($_GET['id'])) {
    header('Location: teams.php');
    exit;
}

$team_id = $_GET['id'];

// Önce bu takıma ait oyuncuları kontrol et
$players_count = $conn->query("SELECT COUNT(*) FROM players WHERE team_id = $team_id")->fetchColumn();

if($players_count > 0) {
    $_SESSION['error'] = "Bu takımın oyuncuları olduğu için silinemez!";
    header("Location: teams.php");
    exit;
}

// Takımı sil
$conn->query("DELETE FROM teams WHERE id = $team_id");
$_SESSION['success'] = "Takım başarıyla silindi!";
header("Location: teams.php");
exit;
?>