<?php include 'check_admin.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php
if(!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

include '../config.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canlı Maçlar - Futbol İstatistik</title>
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
                    <div class="admin-title">Canlı Maçlar</div>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Canlı Maçlar</h2>
                        
                        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                            <?php
                            $liveMatches = $conn->query("SELECT m.*, ht.name AS home_team, at.name AS away_team 
                                                        FROM matches m
                                                        JOIN teams ht ON m.home_team_id = ht.id
                                                        JOIN teams at ON m.away_team_id = at.id
                                                        WHERE m.is_live = 1
                                                        ORDER BY match_date DESC");
                            
                            if($liveMatches->rowCount() > 0):
                                while($match = $liveMatches->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"><?= $match['home_team'] ?> vs <?= $match['away_team'] ?></h3>
                                </div>
                                <div class="card-body">
                                    <div class="match-teams">
                                        <div class="team">
                                            <div class="team-logo"><?= substr($match['home_team'], 0, 2) ?></div>
                                            <div class="team-name"><?= $match['home_team'] ?></div>
                                        </div>
                                        <div class="match-score"><?= $match['home_score'] ?> - <?= $match['away_score'] ?></div>
                                        <div class="team">
                                            <div class="team-logo"><?= substr($match['away_team'], 0, 2) ?></div>
                                            <div class="team-name"><?= $match['away_team'] ?></div>
                                        </div>
                                    </div>
                                    <div class="match-time">Başlama: <?= date('H:i', strtotime($match['match_date'])) ?></div>
                                    
                                    <div style="margin-top: 20px; display: flex; gap: 10px;">
                                        <a href="live_match.php?id=<?= $match['id'] ?>" class="btn btn-primary" style="flex:1;">
                                            <i class="fas fa-edit"></i> Yönet
                                        </a>
                                        <a href="stop_live.php?id=<?= $match['id'] ?>" class="btn btn-secondary" style="flex:1;">
                                            <i class="fas fa-stop"></i> Durdur
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; else: ?>
                            <div class="card">
                                <div class="card-body" style="text-align: center; padding: 40px;">
                                    <i class="fas fa-futbol" style="font-size: 3rem; color: var(--gray); margin-bottom: 20px;"></i>
                                    <h3>Şu anda canlı maç yok</h3>
                                    <p>Yeni bir canlı maç başlatmak için maç ekleyin</p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>