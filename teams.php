<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takımlar - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Takımlar</h2>
                <p>Süper Lig'de yer alan tüm takımlar</p>
            </div>
            
            <div class="grid">
                <?php
                $teams = $conn->query("SELECT * FROM teams ORDER BY name");
                while($team = $teams->fetch(PDO::FETCH_ASSOC)):
                ?>
                <a href="team.php?id=<?= $team['id'] ?>" class="card">
                    <div class="card-header">
                        <h3 class="card-title"><?= $team['name'] ?></h3>
                    </div>
                    <div class="card-body" style="text-align: center;">
                        <div class="team-logo" style="margin: 0 auto 15px; font-size: 3rem;">
                            <?= substr($team['name'], 0, 2) ?>
                        </div>
                        <p><i class="fas fa-calendar-alt"></i> Kuruluş: <?= $team['founded_year'] ?></p>
                        <p><i class="fas fa-stadium"></i> Stadyum: <?= $team['stadium'] ?></p>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>