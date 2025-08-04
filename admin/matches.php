<?php include 'check_admin.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php
//session_start()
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
    <title>Maç Yönetimi - Futbol İstatistik</title>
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
                    <div class="admin-title">Maç Yönetimi</div>
                    <a href="add_match.php" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Maç Ekle</a>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Maç Listesi</h2>
                        
                        <table class="league-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ev Sahibi</th>
                                    <th>Deplasman</th>
                                    <th>Tarih</th>
                                    <th>Skor</th>
                                    <th>Durum</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $matches = $conn->query("SELECT m.*, ht.name AS home_team, at.name AS away_team 
                                                        FROM matches m
                                                        JOIN teams ht ON m.home_team_id = ht.id
                                                        JOIN teams at ON m.away_team_id = at.id
                                                        ORDER BY match_date DESC");
                                
                                while($match = $matches->fetch(PDO::FETCH_ASSOC)):
                                ?>
                                <tr>
                                    <td><?= $match['id'] ?></td>
                                    <td><?= $match['home_team'] ?></td>
                                    <td><?= $match['away_team'] ?></td>
                                    <td><?= date('d.m.Y H:i', strtotime($match['match_date'])) ?></td>
                                    <td><?= $match['home_score'] ?>-<?= $match['away_score'] ?></td>
                                    <td>
                                        <?php if($match['is_live']): ?>
                                            <span class="live-badge">CANLI</span>
                                        <?php else: ?>
                                            <span class="past-badge">TAMAMLANDI</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_match.php?id=<?= $match['id'] ?>" class="btn btn-primary btn-sm">Düzenle</a>
                                        <a href="live_match.php?id=<?= $match['id'] ?>" class="btn btn-secondary btn-sm">Canlı Yönet</a>
                                        <a href="delete_match.php?id=<?= $match['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bu maçı silmek istediğinize emin misiniz?')">Sil</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>