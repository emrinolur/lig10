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
    <title>Oyuncu Yönetimi - Futbol İstatistik</title>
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
                    <div class="admin-title">Oyuncu Yönetimi</div>
                    <a href="add_player.php" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Oyuncu Ekle</a>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Oyuncu Listesi</h2>
                        
                        <table class="league-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Oyuncu Adı</th>
                                    <th>Takım</th>
                                    <th>Pozisyon</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $players = $conn->query("SELECT p.*, t.name AS team_name 
                                                       FROM players p
                                                       JOIN teams t ON p.team_id = t.id
                                                       ORDER BY p.name");
                                while($player = $players->fetch(PDO::FETCH_ASSOC)):
                                ?>
                                <tr>
                                    <td><?= $player['id'] ?></td>
                                    <td><?= $player['name'] ?></td>
                                    <td><?= $player['team_name'] ?></td>
                                    <td><?= $player['position'] ?></td>
                                    <td>
                                        <a href="edit_player.php?id=<?= $player['id'] ?>" class="btn btn-primary btn-sm">Düzenle</a>
                                        <a href="delete_player.php?id=<?= $player['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bu oyuncuyu silmek istediğinize emin misiniz?')">Sil</a>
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