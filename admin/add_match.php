<?php include 'check_admin.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php
if(!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

include '../config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $home_team_id = $_POST['home_team_id'];
    $away_team_id = $_POST['away_team_id'];
    $match_date = $_POST['match_date'];
    $youtube_link = $_POST['youtube_link'];
    $is_live = isset($_POST['is_live']) ? 1 : 0;
    
    $stmt = $conn->prepare("INSERT INTO matches (home_team_id, away_team_id, match_date, youtube_link, is_live) 
                           VALUES (:home_team_id, :away_team_id, :match_date, :youtube_link, :is_live)");
    $stmt->bindParam(':home_team_id', $home_team_id);
    $stmt->bindParam(':away_team_id', $away_team_id);
    $stmt->bindParam(':match_date', $match_date);
    $stmt->bindParam(':youtube_link', $youtube_link);
    $stmt->bindParam(':is_live', $is_live);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Maç başarıyla eklendi!";
        header('Location: matches.php');
        exit;
    } else {
        $error = "Maç eklenirken bir hata oluştu!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maç Ekle - Futbol İstatistik</title>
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
                    <div class="admin-title">Maç Ekle</div>
                    <a href="matches.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri Dön</a>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Yeni Maç Ekle</h2>
                        
                        <?php if(isset($error)): ?>
                            <div class="alert" style="background: var(--danger); color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                                <?= $error ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label>Ev Sahibi Takım</label>
                                <select name="home_team_id" class="form-control" required>
                                    <option value="">Takım Seçin</option>
                                    <?php
                                    $teams = $conn->query("SELECT * FROM teams ORDER BY name");
                                    while($team = $teams->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<option value='{$team['id']}'>{$team['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Deplasman Takım</label>
                                <select name="away_team_id" class="form-control" required>
                                    <option value="">Takım Seçin</option>
                                    <?php
                                    $teams = $conn->query("SELECT * FROM teams ORDER BY name");
                                    while($team = $teams->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<option value='{$team['id']}'>{$team['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Maç Tarihi ve Saati</label>
                                <input type="datetime-local" name="match_date" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>YouTube Linki (Özet için)</label>
                                <input type="url" name="youtube_link" class="form-control" placeholder="https://youtube.com/...">
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="is_live" value="1"> Canlı Maç
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Maçı Ekle</button>
                        </form>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>