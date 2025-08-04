<?php 
require_once 'check_admin.php';

// Ayarları veritabanından çek (düzeltilmiş versiyon)
$settings = [];
$stmt = $conn->query("SELECT setting_key, setting_value FROM site_settings");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $conn->beginTransaction();
        
        // Text ayarlarını güncelle
        $textSettings = ['site_title', 'site_description', 'site_keywords'];
        foreach($textSettings as $key) {
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) 
                                  VALUES (?, ?) 
                                  ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $_POST[$key], $_POST[$key]]);
        }
        
        // Renk ayarlarını güncelle
        $colorSettings = ['primary_color', 'secondary_color'];
        foreach($colorSettings as $key) {
            $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) 
                                  VALUES (?, ?) 
                                  ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $_POST[$key], $_POST[$key]]);
        }
        
        // Dosya yükleme işlemi
        if(!empty($_FILES['background_image']['name'])) {
            $uploadDir = '../uploads/';
            if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = uniqid() . '_' . basename($_FILES['background_image']['name']);
            $targetFile = $uploadDir . $fileName;
            
            if(move_uploaded_file($_FILES['background_image']['tmp_name'], $targetFile)) {
                // Önceki resmi sil
                if(!empty($settings['background_image']) && file_exists($uploadDir . $settings['background_image'])) {
                    unlink($uploadDir . $settings['background_image']);
                }
                
                $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) 
                                      VALUES ('background_image', ?) 
                                      ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$fileName, $fileName]);
            }
        }
        
        $conn->commit();
        $_SESSION['success'] = "Ayarlar başarıyla güncellendi!";
        
        // Ayarları yeniden yükle
        $settings = [];
        $stmt = $conn->query("SELECT setting_key, setting_value FROM site_settings");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    } catch(PDOException $e) {
        $conn->rollBack();
        $_SESSION['error'] = "Ayarlar güncellenirken hata oluştu: " . $e->getMessage();
    }
    
    header("Location: settings.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Ayarları - Futbol İstatistik</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Mevcut ayarları CSS'e uygula -->
    <style>
        :root {
            --primary: <?= htmlspecialchars($settings['primary_color'] ?? '#1e3a8a') ?>;
            --secondary: <?= htmlspecialchars($settings['secondary_color'] ?? '#dc2626') ?>;
        }
        body {
            <?php if(!empty($settings['background_image'])): ?>
                background-image: url('../uploads/<?= htmlspecialchars($settings['background_image']) ?>');
                background-size: cover;
                background-attachment: fixed;
                background-position: center;
            <?php endif; ?>
        }
    </style>
</head>
<body>
    <?php include 'admin_header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="admin-panel">
                <div class="admin-header">
                    <div class="admin-title">Site Ayarları</div>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Genel Ayarlar</h2>
                        
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success">
                                <?= $_SESSION['success'] ?>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger">
                                <?= $_SESSION['error'] ?>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="card" style="margin-bottom: 20px;">
                                <div class="card-header">
                                    <h3 class="card-title">Site Bilgileri</h3>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Site Başlığı</label>
                                        <input type="text" name="site_title" class="form-control" 
                                               value="<?= htmlspecialchars($settings['site_title'] ?? 'Futbol İstatistik') ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Site Açıklaması</label>
                                        <textarea name="site_description" class="form-control" rows="3"><?= 
                                            htmlspecialchars($settings['site_description'] ?? 'Futbol istatistikleri ve canlı maç takibi') 
                                        ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Site Anahtar Kelimeleri</label>
                                        <input type="text" name="site_keywords" class="form-control" 
                                               value="<?= htmlspecialchars($settings['site_keywords'] ?? 'futbol, istatistik, maç, puan durumu') ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card" style="margin-bottom: 20px;">
                                <div class="card-header">
                                    <h3 class="card-title">Tasarım Ayarları</h3>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Ana Renk</label>
                                        <input type="color" name="primary_color" class="form-control" 
                                               value="<?= htmlspecialchars($settings['primary_color'] ?? '#1e3a8a') ?>" style="height: 40px;">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>İkincil Renk</label>
                                        <input type="color" name="secondary_color" class="form-control" 
                                               value="<?= htmlspecialchars($settings['secondary_color'] ?? '#dc2626') ?>" style="height: 40px;">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Arkaplan Resmi</label>
                                        <input type="file" name="background_image" class="form-control">
                                        <?php if(!empty($settings['background_image'])): ?>
                                            <div style="margin-top: 10px;">
                                                <img src="../uploads/<?= htmlspecialchars($settings['background_image']) ?>" 
                                                     alt="Mevcut Arkaplan" style="max-width: 200px;">
                                                <p class="text-muted">Mevcut resim: <?= htmlspecialchars($settings['background_image']) ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Ayarları Kaydet</button>
                        </form>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>