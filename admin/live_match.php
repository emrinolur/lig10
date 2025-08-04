<?php 
// Oturum kontrolü
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: ../login.php');
    exit;
}

include '../config.php';

$match_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$match_id) {
    header('Location: live_matches.php');
    exit;
}

// Maç bilgilerini güvenli şekilde al
$stmt = $conn->prepare("SELECT m.*, ht.name AS home_team, at.name AS away_team 
                      FROM matches m
                      JOIN teams ht ON m.home_team_id = ht.id
                      JOIN teams at ON m.away_team_id = at.id
                      WHERE m.id = :id");
$stmt->bindParam(':id', $match_id, PDO::PARAM_INT);
$stmt->execute();
$match = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$match) {
    header('Location: live_matches.php');
    exit;
}

// Olay ekleme
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $player_id = filter_input(INPUT_POST, 'player_id', FILTER_VALIDATE_INT);
    $minute = filter_input(INPUT_POST, 'minute', FILTER_VALIDATE_INT, 
                          ['options' => ['min_range' => 1, 'max_range' => 120]]);
    $event_type = filter_input(INPUT_POST, 'event_type', FILTER_SANITIZE_STRING);
    
    if ($player_id && $minute && $event_type) {
        $stmt = $conn->prepare("INSERT INTO match_events (match_id, player_id, minute, event_type) 
                               VALUES (:match_id, :player_id, :minute, :event_type)");
        $stmt->bindParam(':match_id', $match_id, PDO::PARAM_INT);
        $stmt->bindParam(':player_id', $player_id, PDO::PARAM_INT);
        $stmt->bindParam(':minute', $minute, PDO::PARAM_INT);
        $stmt->bindParam(':event_type', $event_type);
        $stmt->execute();
        
        // Gol ise skoru güncelle
        if ($event_type == 'gol') {
            $stmt = $conn->prepare("SELECT team_id FROM players WHERE id = :player_id");
            $stmt->bindParam(':player_id', $player_id, PDO::PARAM_INT);
            $stmt->execute();
            $player_team = $stmt->fetchColumn();
            
            if ($player_team == $match['home_team_id']) {
                $stmt = $conn->prepare("UPDATE matches SET home_score = home_score + 1 WHERE id = :id");
            } else {
                $stmt = $conn->prepare("UPDATE matches SET away_score = away_score + 1 WHERE id = :id");
            }
            $stmt->bindParam(':id', $match_id, PDO::PARAM_INT);
            $stmt->execute();
        }
        
        // Canlı durumunu güncelle
        $stmt = $conn->prepare("UPDATE matches SET is_live = 1 WHERE id = :id");
        $stmt->bindParam(':id', $match_id, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    // Maçı durdurma işlemi
    if (isset($_POST['stop_live'])) {
        $stmt = $conn->prepare("UPDATE matches SET is_live = 0 WHERE id = :id");
        $stmt->bindParam(':id', $match_id, PDO::PARAM_INT);
        $stmt->execute();
        header('Location: live_matches.php');
        exit;
    }
    
    header("Location: live_match.php?id=$match_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canlı Maç Yönetimi - Futbol İstatistik</title>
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
                    <div class="admin-title">Canlı Maç Yönetimi: <?= htmlspecialchars($match['home_team']) ?> vs <?= htmlspecialchars($match['away_team']) ?></div>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Maç Bilgileri</h3>
                            </div>
                            <div class="card-body">
                                <div class="match-teams">
                                    <div class="team">
                                        <div class="team-logo"><?= substr($match['home_team'], 0, 2) ?></div>
                                        <div class="team-name"><?= htmlspecialchars($match['home_team']) ?></div>
                                    </div>
                                    <div class="match-score"><?= $match['home_score'] ?> - <?= $match['away_score'] ?></div>
                                    <div class="team">
                                        <div class="team-logo"><?= substr($match['away_team'], 0, 2) ?></div>
                                        <div class="team-name"><?= htmlspecialchars($match['away_team']) ?></div>
                                    </div>
                                </div>
                                <div class="match-time">Başlama: <?= date('H:i', strtotime($match['match_date'])) ?></div>
                            </div>
                        </div>
                        
                        <div class="admin-grid">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Olay Ekle</h3>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <div class="form-group">
                                            <label>Oyuncu</label>
                                            <select name="player_id" class="form-control" required>
                                                <option value="">Oyuncu Seçin</option>
                                                <?php
                                                $stmt = $conn->prepare("SELECT p.id, p.name, t.name AS team_name 
                                                                        FROM players p
                                                                        JOIN teams t ON p.team_id = t.id
                                                                        WHERE t.id = :home_team OR t.id = :away_team");
                                                $stmt->bindParam(':home_team', $match['home_team_id'], PDO::PARAM_INT);
                                                $stmt->bindParam(':away_team', $match['away_team_id'], PDO::PARAM_INT);
                                                $stmt->execute();
                                                
                                                while($player = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                    echo "<option value='{$player['id']}'>".htmlspecialchars($player['name'])." (".htmlspecialchars($player['team_name']).")</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Dakika</label>
                                            <input type="number" name="minute" class="form-control" min="1" max="120" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Olay Tipi</label>
                                            <select name="event_type" class="form-control" required>
                                                <option value="gol">Gol</option>
                                                <option value="sarı_kart">Sarı Kart</option>
                                                <option value="kırmızı_kart">Kırmızı Kart</option>
                                                <option value="sakatlık">Sakatlık</option>
                                                <option value="asist">Asist</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-buttons">
                                            <button type="submit" class="btn btn-primary">Olayı Ekle</button>
                                            <button type="submit" name="stop_live" class="btn btn-danger" onclick="return confirm('Maçı durdurmak istediğinize emin misiniz?')">
                                                Maçı Durdur
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Maç Olayları</h3>
                                </div>
                                <div class="card-body">
                                    <?php
                                    $stmt = $conn->prepare("SELECT me.*, p.name AS player_name 
                                                           FROM match_events me
                                                           JOIN players p ON me.player_id = p.id
                                                           WHERE match_id = :match_id
                                                           ORDER BY minute DESC");
                                    $stmt->bindParam(':match_id', $match_id, PDO::PARAM_INT);
                                    $stmt->execute();
                                    
                                    if ($stmt->rowCount() > 0):
                                    ?>
                                    <table class="league-table">
                                        <thead>
                                            <tr>
                                                <th>Dakika</th>
                                                <th>Oyuncu</th>
                                                <th>Olay</th>
                                                <th>İşlem</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            while($event = $stmt->fetch(PDO::FETCH_ASSOC)):
                                                $event_types = [
                                                    'gol' => '⚽ Gol',
                                                    'sarı_kart' => '🟨 Sarı Kart',
                                                    'kırmızı_kart' => '🟥 Kırmızı Kart',
                                                    'sakatlık' => '🏥 Sakatlık',
                                                    'asist' => '🥅 Asist'
                                                ];
                                            ?>
                                            <tr>
                                                <td><?= $event['minute'] ?></td>
                                                <td><?= htmlspecialchars($event['player_name']) ?></td>
                                                <td><?= $event_types[$event['event_type']] ?></td>
                                                <td>
                                                    <a href="delete_event.php?id=<?= $event['id'] ?>&match_id=<?= $match_id ?>" 
                                                       class="btn btn-danger btn-sm"
                                                       onclick="return confirm('Bu olayı silmek istediğinize emin misiniz?')">
                                                        Sil
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                    <?php else: ?>
                                    <p class="no-events">Henüz olay eklenmemiş</p>
                                    <?php endif; ?>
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