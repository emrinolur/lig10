<?php
require_once 'check_admin.php';

if(!isset($_GET['id'])) {
    header('Location: matches.php');
    exit;
}

$match_id = $_GET['id'];
$match = $conn->query("SELECT m.*, ht.name AS home_team, at.name AS away_team 
                      FROM matches m
                      JOIN teams ht ON m.home_team_id = ht.id
                      JOIN teams at ON m.away_team_id = at.id
                      WHERE m.id = $match_id")->fetch(PDO::FETCH_ASSOC);

$teams = $conn->query("SELECT * FROM teams ORDER BY name");

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $home_team_id = $_POST['home_team_id'];
    $away_team_id = $_POST['away_team_id'];
    $match_date = $_POST['match_date'];
    $home_score = $_POST['home_score'];
    $away_score = $_POST['away_score'];
    $is_live = isset($_POST['is_live']) ? 1 : 0;
    $youtube_link = $_POST['youtube_link'];
    
    $stmt = $conn->prepare("UPDATE matches SET 
                          home_team_id = ?, away_team_id = ?, match_date = ?, 
                          home_score = ?, away_score = ?, is_live = ?, youtube_link = ?
                          WHERE id = ?");
    $stmt->execute([$home_team_id, $away_team_id, $match_date, $home_score, $away_score, $is_live, $youtube_link, $match_id]);
    
    $_SESSION['success'] = "Maç başarıyla güncellendi!";
    header("Location: matches.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maç Düzenle - Admin Panel</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'admin_header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="admin-panel">
                <div class="admin-header">
                    <div class="admin-title">Maç Düzenle: <?= htmlspecialchars($match['home_team']) ?> vs <?= htmlspecialchars($match['away_team']) ?></div>
                    <a href="matches.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri Dön</a>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label>Ev Sahibi Takım</label>
                                <select name="home_team_id" class="form-control" required>
                                    <?php 
                                    $teams->execute();
                                    while($team = $teams->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?= $team['id'] ?>" <?= $team['id'] == $match['home_team_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($team['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Deplasman Takımı</label>
                                <select name="away_team_id" class="form-control" required>
                                    <?php 
                                    $teams->execute();
                                    while($team = $teams->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?= $team['id'] ?>" <?= $team['id'] == $match['away_team_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($team['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Maç Tarihi ve Saati</label>
                                <input type="datetime-local" name="match_date" class="form-control" 
                                       value="<?= date('Y-m-d\TH:i', strtotime($match['match_date'])) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Ev Sahibi Skor</label>
                                <input type="number" name="home_score" class="form-control" value="<?= htmlspecialchars($match['home_score']) ?>" min="0">
                            </div>
                            
                            <div class="form-group">
                                <label>Deplasman Skor</label>
                                <input type="number" name="away_score" class="form-control" value="<?= htmlspecialchars($match['away_score']) ?>" min="0">
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="is_live" <?= $match['is_live'] ? 'checked' : '' ?>> Canlı Maç
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label>YouTube Linki (Özet)</label>
                                <input type="url" name="youtube_link" class="form-control" value="<?= htmlspecialchars($match['youtube_link']) ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Güncelle</button>
                        </form>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>