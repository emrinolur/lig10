<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maçlar - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Maçlar</h2>
                <p>Tüm lig maçları ve sonuçları</p>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter"></i> Filtrele</h3>
                </div>
                <div class="card-body">
                    <form method="GET" style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <div class="form-group" style="flex: 1; min-width: 200px;">
                            <label>Takım</label>
                            <select name="team" class="form-control">
                                <option value="">Tüm Takımlar</option>
                                <?php
                                $teams = $conn->query("SELECT * FROM teams ORDER BY name");
                                while($team = $teams->fetch(PDO::FETCH_ASSOC)) {
                                    $selected = ($_GET['team'] == $team['id']) ? 'selected' : '';
                                    echo "<option value='{$team['id']}' $selected>{$team['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group" style="flex: 1; min-width: 200px;">
                            <label>Tarih Aralığı</label>
                            <input type="date" name="start_date" class="form-control" value="<?= $_GET['start_date'] ?? '' ?>">
                        </div>
                        
                        <div class="form-group" style="flex: 1; min-width: 200px;">
                            <label>&nbsp;</label>
                            <input type="date" name="end_date" class="form-control" value="<?= $_GET['end_date'] ?? '' ?>">
                        </div>
                        
                        <div class="form-group" style="align-self: flex-end;">
                            <button type="submit" class="btn btn-primary">Filtrele</button>
                            <a href="matches.php" class="btn btn-secondary">Sıfırla</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card" style="margin-top: 30px;">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-futbol"></i> Maç Listesi</h3>
                </div>
                <div class="card-body">
                    <table class="league-table">
                        <thead>
                            <tr>
                                <th>Tarih</th>
                                <th>Maç</th>
                                <th>Sonuç</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $where = [];
                            $params = [];
                            
                            if(!empty($_GET['team'])) {
                                $where[] = "(home_team_id = :team OR away_team_id = :team)";
                                $params[':team'] = $_GET['team'];
                            }
                            
                            if(!empty($_GET['start_date'])) {
                                $where[] = "match_date >= :start_date";
                                $params[':start_date'] = $_GET['start_date'];
                            }
                            
                            if(!empty($_GET['end_date'])) {
                                $where[] = "match_date <= :end_date";
                                $params[':end_date'] = $_GET['end_date'];
                            }
                            
                            $sql = "SELECT m.*, ht.name AS home_team, at.name AS away_team 
                                    FROM matches m
                                    JOIN teams ht ON m.home_team_id = ht.id
                                    JOIN teams at ON m.away_team_id = at.id";
                            
                            if(!empty($where)) {
                                $sql .= " WHERE " . implode(" AND ", $where);
                            }
                            
                            $sql .= " ORDER BY match_date DESC";
                            
                            $stmt = $conn->prepare($sql);
                            $stmt->execute($params);
                            
                            while($match = $stmt->fetch(PDO::FETCH_ASSOC)):
                                $status = $match['is_live'] ? 'CANLI' : 'TAMAMLANDI';
                                $status_class = $match['is_live'] ? 'live-badge' : 'past-badge';
                            ?>
                            <tr>
                                <td><?= date('d.m.Y H:i', strtotime($match['match_date'])) ?></td>
                                <td><?= $match['home_team'] ?> vs <?= $match['away_team'] ?></td>
                                <td><?= $match['home_score'] ?> - <?= $match['away_score'] ?></td>
                                <td><span class="<?= $status_class ?>"><?= $status ?></span></td>
                                <td>
                                    <?php if($match['youtube_link']): ?>
                                        <a href="<?= $match['youtube_link'] ?>" target="_blank" class="btn btn-secondary btn-sm">
                                            <i class="fab fa-youtube"></i> Özet
                                        </a>
                                    <?php endif; ?>
                                    <a href="match_detail.php?id=<?= $match['id'] ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-info-circle"></i> Detay
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>