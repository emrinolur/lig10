<?php 
include 'config.php';
$team_id = $_GET['id'];
$team = $conn->query("SELECT * FROM teams WHERE id = $team_id")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $team['name'] ?> - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="team-header" style="text-align: center; margin-bottom: 40px;">
                <div class="team-logo" style="width: 120px; height: 120px; margin: 0 auto 20px; font-size: 3rem;">
                    <?= substr($team['name'], 0, 2) ?>
                </div>
                <h1><?= $team['name'] ?></h1>
                <p><i class="fas fa-calendar-alt"></i> Kuruluş: <?= $team['founded_year'] ?> | 
                   <i class="fas fa-stadium"></i> Stadyum: <?= $team['stadium'] ?></p>
            </div>
            
            <div class="section-header">
                <h2>Takım Kadrosu</h2>
            </div>
            
            <div class="grid">
                <?php
                $players = $conn->query("SELECT * FROM players WHERE team_id = $team_id ORDER BY position, name");
                while($player = $players->fetch(PDO::FETCH_ASSOC)):
                    $birthDate = new DateTime($player['birth_date']);
                    $today = new DateTime();
                    $age = $today->diff($birthDate)->y;
                ?>
                <a href="player.php?id=<?= $player['id'] ?>" class="card">
                    <div class="card-body">
                        <div class="player-card">
                            <div class="player-photo">
                                <?php if($player['photo']): ?>
                                    <img src="<?= $player['photo'] ?>" alt="<?= $player['name'] ?>" style="width:100%;border-radius:50%;">
                                <?php else: ?>
                                    <i class="fas fa-user"></i>
                                <?php endif; ?>
                            </div>
                            <div class="player-info">
                                <div class="player-name"><?= $player['name'] ?></div>
                                <div class="player-team"><?= $player['position'] ?> | <?= $age ?> yaş</div>
                            </div>
                        </div>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>