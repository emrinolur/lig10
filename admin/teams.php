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
    <title>Takım Yönetimi - Futbol İstatistik</title>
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
                    <div class="admin-title">Takım Yönetimi</div>
                    <a href="add_team.php" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Takım Ekle</a>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Takım Listesi</h2>
                        
                        <table class="league-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Takım Adı</th>
                                    <th>Kuruluş</th>
                                    <th>Stadyum</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $teams = $conn->query("SELECT * FROM teams ORDER BY name");
                                while($team = $teams->fetch(PDO::FETCH_ASSOC)):
                                ?>
                                <tr>
                                    <td><?= $team['id'] ?></td>
                                    <td><?= $team['name'] ?></td>
                                    <td><?= $team['founded_year'] ?></td>
                                    <td><?= $team['stadium'] ?></td>
                                    <td>
                                        <a href="edit_team.php?id=<?= $team['id'] ?>" class="btn btn-primary btn-sm">Düzenle</a>
                                        <a href="delete_team.php?id=<?= $team['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bu takımı silmek istediğinize emin misiniz?')">Sil</a>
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