<?php 
include 'config.php';
$player_id = $_GET['id'];
$player = $conn->query("SELECT p.*, t.name AS team_name 
                       FROM players p
                       JOIN teams t ON p.team_id = t.id
                       WHERE p.id = $player_id")->fetch(PDO::FETCH_ASSOC);

$birthDate = new DateTime($player['birth_date']);
$today = new DateTime();
$age = $today->diff($birthDate)->y;

$stats = $conn->query("SELECT 
    COUNT(*) AS total_matches,
    SUM(CASE WHEN event_type = 'gol' THEN 1 ELSE 0 END) AS goals,
    SUM(CASE WHEN event_type = 'sarı_kart' THEN 1 ELSE 0 END) AS yellow_cards,
    SUM(CASE WHEN event_type = 'kırmızı_kart' THEN 1 ELSE 0 END) AS red_cards,
    SUM(CASE WHEN event_type = 'asist' THEN 1 ELSE 0 END) AS assists
    FROM match_events
    WHERE player_id = $player_id")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $player['name'] ?> - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="player-profile" style="max-width: 800px; margin: 0 auto;">
                <div class="card">
                    <div class="card-body">
                        <div style="display: flex; gap: 30px; align-items: center; margin-bottom: 30px;">
                            <div class="player-photo" style="width: 150px; height: 150px; font-size: 4rem;">
                                <?php if($player['photo']): ?>
                                    <img src="<?= $player['photo'] ?>" alt="<?= $player['name'] ?>" style="width:100%;border-radius:50%;">
                                <?php else: ?>
                                    <i class="fas fa-user"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h1 style="font-size: 2.5rem; margin-bottom: 10px;"><?= $player['name'] ?></h1>
                                <div style="font-size: 1.2rem; margin-bottom: 5px;">
                                    <i class="fas fa-users"></i> <?= $player['team_name'] ?>
                                </div>
                                <div style="font-size: 1.1rem; color: var(--gray);">
                                    <i class="fas fa-tshirt"></i> <?= $player['position'] ?> | 
                                    <i class="fas fa-birthday-cake"></i> <?= $age ?> yaş |
                                    <i class="fas fa-ruler"></i> <?= $player['height'] ?> cm |
                                    <i class="fas fa-weight"></i> <?= $player['weight'] ?> kg
                                </div>
                            </div>
                        </div>
                        
                        <div class="section-header" style="margin-bottom: 20px;">
                            <h2>İstatistikler</h2>
                        </div>
                        
                        <div class="grid" style="grid-template-columns: repeat(2, 1fr);">
                            <div class="stat-item">
                                <div class="stat-value"><?= $stats['total_matches'] ?></div>
                                <div class="stat-label">Oynadığı Maç</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value"><?= $stats['goals'] ?></div>
                                <div class="stat-label">Gol</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value"><?= $stats['assists'] ?></div>
                                <div class="stat-label">Asist</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value"><?= $stats['yellow_cards'] ?></div>
                                <div class="stat-label">Sarı Kart</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>