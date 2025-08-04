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
    $team_id = $_POST['team_id'];
    $name = $_POST['name'];
    $position = $_POST['position'];
    $birth_date = $_POST['birth_date'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $photo = $_POST['photo']; // Bu kısımda gerçek projede dosya yükleme olmalı
    
    $stmt = $conn->prepare("INSERT INTO players (team_id, name, position, birth_date, height, weight, photo) 
                           VALUES (:team_id, :name, :position, :birth_date, :height, :weight, :photo)");
    $stmt->bindParam(':team_id', $team_id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':position', $position);
    $stmt->bindParam(':birth_date', $birth_date);
    $stmt->bindParam(':height', $height);
    $stmt->bindParam(':weight', $weight);
    $stmt->bindParam(':photo', $photo);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Oyuncu başarıyla eklendi!";
        header('Location: players.php');
        exit;
    } else {
        $error = "Oyuncu eklenirken bir hata oluştu!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oyuncu Ekle - Futbol İstatistik</title>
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
                    <div class="admin-title">Oyuncu Ekle</div>
                    <a href="players.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri Dön</a>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Yeni Oyuncu Ekle</h2>
                        
                        <?php if(isset($error)): ?>
                            <div class="alert" style="background: var(--danger); color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                                <?= $error ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label>Takım</label>
                                <select name="team_id" class="form-control" required>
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
                                <label>Oyuncu Adı</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Pozisyon</label>
                                <select name="position" class="form-control" required>
                                    <option value="">Pozisyon Seçin</option>
                                    <option value="Kaleci">Kaleci</option>
                                    <option value="Defans">Defans</option>
                                    <option value="Orta Saha">Orta Saha</option>
                                    <option value="Forvet">Forvet</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Doğum Tarihi</label>
                                <input type="date" name="birth_date" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Boy (cm)</label>
                                <input type="number" name="height" class="form-control" min="150" max="220" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Kilo (kg)</label>
                                <input type="number" name="weight" class="form-control" min="50" max="120" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Fotoğraf URL</label>
                                <input type="text" name="photo" class="form-control" placeholder="https://...">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Oyuncuyu Ekle</button>
                        </form>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>