<?php
require_once 'check_admin.php';

if(!isset($_GET['id'])) {
    header('Location: matches.php');
    exit;
}

$match_id = $_GET['id'];

// Maça ait olayları sil
$conn->query("DELETE FROM match_events WHERE match_id = $match_id");

// Maçı sil
$conn->query("DELETE FROM matches WHERE id = $match_id");

$_SESSION['success'] = "Maç ve ilişkili kayıtlar başarıyla silindi!";
header("Location: matches.php");
exit;
?>