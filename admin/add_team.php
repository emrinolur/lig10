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
    $name = $_POST['name'];
    $founded_year = $_POST['founded_year'];
    $stadium = $_POST['stadium'];
    
    $stmt = $conn->prepare("INSERT INTO teams (name, founded_year, stadium) 
                           VALUES (:name, :founded_year, :stadium)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':founded_year', $founded_year);
    $stmt->bindParam(':stadium', $stadium);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Takım başarıyla eklendi!";
        header('Location: teams.php');
        exit;
    } else {
        $error = "Takım eklenirken bir hata oluştu!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takım Ekle - Futbol İstatistik</title>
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
                    <div class="admin-title">Takım Ekle</div>
                    <a href="teams.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri Dön</a>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Yeni Takım Ekle</h2>
                        
                        <?php if(isset($error)): ?>
                            <div class="alert" style="background: var(--danger); color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                                <?= $error ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label>Takım Adı</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Kuruluş Yılı</label>
                                <input type="number" name="founded_year" class="form-control" min="1800" max="2023" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Stadyum</label>
                                <input type="text" name="stadium" class="form-control" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Takımı Ekle</button>
                        </form>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>