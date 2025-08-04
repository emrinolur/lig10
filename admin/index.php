<?php 
// Oturum kontrolü
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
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
    <title>Admin Paneli - Futbol İstatistik</title>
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
                    <div class="admin-title">Yönetim Paneli</div>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Hoş Geldiniz, <?= htmlspecialchars($_SESSION['username']) ?></h2>
                        
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon bg-primary">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-value">
                                    <?= $conn->query("SELECT COUNT(*) FROM teams")->fetchColumn() ?>
                                </div>
                                <div class="stat-label">Takım</div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon bg-secondary">
                                    <i class="fas fa-running"></i>
                                </div>
                                <div class="stat-value">
                                    <?= $conn->query("SELECT COUNT(*) FROM players")->fetchColumn() ?>
                                </div>
                                <div class="stat-label">Oyuncu</div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon bg-success">
                                    <i class="fas fa-futbol"></i>
                                </div>
                                <div class="stat-value">
                                    <?= $conn->query("SELECT COUNT(*) FROM matches")->fetchColumn() ?>
                                </div>
                                <div class="stat-label">Maç</div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon bg-warning">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="stat-value">
                                    <?= $conn->query("SELECT COUNT(*) FROM match_events")->fetchColumn() ?>
                                </div>
                                <div class="stat-label">Maç Olayı</div>
                            </div>
                        </div>
                        
                        <div class="dashboard-grid">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Son Eklenen Maçlar</h3>
                                </div>
                                <div class="card-body">
                                    <table class="league-table">
                                        <thead>
                                            <tr>
                                                <th>Maç</th>
                                                <th>Tarih</th>
                                                <th>Durum</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $stmt = $conn->prepare("SELECT m.*, ht.name AS home_team, at.name AS away_team 
                                                                    FROM matches m
                                                                    JOIN teams ht ON m.home_team_id = ht.id
                                                                    JOIN teams at ON m.away_team_id = at.id
                                                                    ORDER BY match_date DESC LIMIT 5");
                                            $stmt->execute();
                                            
                                            while($match = $stmt->fetch(PDO::FETCH_ASSOC)):
                                                $status = $match['is_live'] ? 'CANLI' : 'TAMAMLANDI';
                                                $status_class = $match['is_live'] ? 'live-badge' : 'past-badge';
                                            ?>
                                            <tr>
                                                <td><?= htmlspecialchars($match['home_team']) ?> vs <?= htmlspecialchars($match['away_team']) ?></td>
                                                <td><?= date('d.m.Y H:i', strtotime($match['match_date'])) ?></td>
                                                <td><span class="<?= $status_class ?>"><?= $status ?></span></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Gol Kralları</h3>
                                </div>
                                <div class="card-body">
                                    <table class="league-table">
                                        <thead>
                                            <tr>
                                                <th>Oyuncu</th>
                                                <th>Takım</th>
                                                <th>Gol</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $stmt = $conn->prepare("SELECT p.name, t.name AS team_name, 
                                                                   (SELECT COUNT(*) FROM match_events 
                                                                    WHERE player_id = p.id AND event_type = 'gol') AS goals
                                                                   FROM players p
                                                                   JOIN teams t ON p.team_id = t.id
                                                                   ORDER BY goals DESC LIMIT 5");
                                            $stmt->execute();
                                            
                                            while($player = $stmt->fetch(PDO::FETCH_ASSOC)):
                                            ?>
                                            <tr>
                                                <td><?= htmlspecialchars($player['name']) ?></td>
                                                <td><?= htmlspecialchars($player['team_name']) ?></td>
                                                <td><?= $player['goals'] ?: 0 ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>