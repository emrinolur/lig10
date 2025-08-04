<?php 
include 'config.php';
$match_id = $_GET['id'];
$match = $conn->query("SELECT m.*, ht.name AS home_team, at.name AS away_team 
                      FROM matches m
                      JOIN teams ht ON m.home_team_id = ht.id
                      JOIN teams at ON m.away_team_id = at.id
                      WHERE m.id = $match_id")->fetch(PDO::FETCH_ASSOC);

$events = $conn->query("SELECT me.*, p.name AS player_name, t.name AS team_name 
                       FROM match_events me
                       JOIN players p ON me.player_id = p.id
                       JOIN teams t ON p.team_id = t.id
                       WHERE match_id = $match_id
                       ORDER BY minute ASC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $match['home_team'] ?> vs <?= $match['away_team'] ?> - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Maç Detayları</h2>
                <p><?= $match['home_team'] ?> vs <?= $match['away_team'] ?></p>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt"></i> 
                        <?= date('d.m.Y H:i', strtotime($match['match_date'])) ?>
                    </h3>
                </div>
                <div class="card-body">
                    <div class="match-teams" style="margin-bottom: 30px;">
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
                    
                    <?php if($events->rowCount() > 0): ?>
                    <h3 style="margin-bottom: 20px;">Maç Olayları</h3>
                    <div class="timeline">
                        <?php while($event = $events->fetch(PDO::FETCH_ASSOC)):
                            $event_types = [
                                'gol' => ['icon' => '⚽', 'color' => 'var(--success)'],
                                'sarı_kart' => ['icon' => '🟨', 'color' => 'var(--warning)'],
                                'kırmızı_kart' => ['icon' => '🟥', 'color' => 'var(--danger)'],
                                'sakatlık' => ['icon' => '🏥', 'color' => 'var(--secondary)'],
                                'asist' => ['icon' => '🥅', 'color' => 'var(--primary)']
                            ];
                        ?>
                        <div class="timeline-item">
                            <div class="timeline-time"><?= $event['minute'] ?>'</div>
                            <div class="timeline-content" style="border-left-color: <?= $event_types[$event['event_type']]['color'] ?>">
                                <div class="timeline-icon" style="background: <?= $event_types[$event['event_type']]['color'] ?>">
                                    <?= $event_types[$event['event_type']]['icon'] ?>
                                </div>
                                <div>
                                    <strong><?= $event['player_name'] ?></strong> (<?= $event['team_name'] ?>)
                                    <div><?= $event_types[$event['event_type']]['icon'] ?> 
                                    <?= ucfirst(str_replace('_', ' ', $event['event_type'])) ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                        <p style="text-align: center; padding: 20px;">Bu maç için kayıtlı olay bulunamadı.</p>
                    <?php endif; ?>
                    
                    <?php if($match['youtube_link']): ?>
                    <div style="margin-top: 40px; text-align: center;">
                        <a href="<?= $match['youtube_link'] ?>" target="_blank" class="btn btn-secondary">
                            <i class="fab fa-youtube"></i> Maç Özetini İzle
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>