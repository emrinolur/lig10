<?php
require_once 'check_admin.php';

// Sponsorları listele
$sponsors = $conn->query("SELECT * FROM sponsors ORDER BY display_order")->fetchAll(PDO::FETCH_ASSOC);

// Sponsor ekleme/güncelleme
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $website_url = $_POST['website_url'];
    $display_order = $_POST['display_order'];
    $id = $_POST['id'] ?? null;

    try {
        if (!empty($_FILES['logo']['name'])) {
            $uploadDir = '../uploads/sponsors/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = uniqid() . '_' . basename($_FILES['logo']['name']);
            $targetFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetFile)) {
                $logo_url = 'uploads/sponsors/' . $fileName;
            } else {
                throw new Exception("Resim yüklenirken hata oluştu.");
            }
        } else {
            if ($id) {
                // Güncellemede resim değişmemişse
                $logo_url = $_POST['existing_logo'] ?? '';
            } else {
                throw new Exception("Lütfen bir logo seçin.");
            }
        }
        
        if ($id) {
            // Güncelleme
            $stmt = $conn->prepare("UPDATE sponsors SET name = ?, logo_url = ?, website_url = ?, display_order = ? WHERE id = ?");
            $stmt->execute([$name, $logo_url, $website_url, $display_order, $id]);
            $_SESSION['success'] = "Sponsor başarıyla güncellendi!";
        } else {
            // Ekleme
            $stmt = $conn->prepare("INSERT INTO sponsors (name, logo_url, website_url, display_order) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $logo_url, $website_url, $display_order]);
            $_SESSION['success'] = "Sponsor başarıyla eklendi!";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
    header("Location: admin_sponsors.php");
    exit;
}

// Sponsor silme
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM sponsors WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Sponsor başarıyla silindi!";
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
    header("Location: admin_sponsors.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sponsor Yönetimi - Futbol İstatistik</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .league-table img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <?php include 'admin_header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="admin-panel">
                <div class="admin-header">
                    <div class="admin-title">Sponsor Yönetimi</div>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Sponsorlar</h2>
                        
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
                        
                        <div class="card" style="margin-bottom: 30px;">
                            <div class="card-header">
                                <h3 class="card-title"><?= isset($_GET['edit']) ? 'Sponsor Düzenle' : 'Yeni Sponsor Ekle' ?></h3>
                            </div>
                            <div class="card-body">
                                <?php
                                $sponsor = null;
                                if (isset($_GET['edit'])) {
                                    $id = $_GET['edit'];
                                    $stmt = $conn->prepare("SELECT * FROM sponsors WHERE id = ?");
                                    $stmt->execute([$id]);
                                    $sponsor = $stmt->fetch(PDO::FETCH_ASSOC);
                                }
                                ?>
                                <form method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?= $sponsor['id'] ?? '' ?>">
                                    <div class="form-group">
                                        <label>Sponsor Adı</label>
                                        <input type="text" name="name" class="form-control" required 
                                               value="<?= $sponsor['name'] ?? '' ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Web Sitesi URL</label>
                                        <input type="url" name="website_url" class="form-control" required 
                                               value="<?= $sponsor['website_url'] ?? '' ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Sıralama (Küçük sayı önce gelir)</label>
                                        <input type="number" name="display_order" class="form-control" required 
                                               value="<?= $sponsor['display_order'] ?? 0 ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Sponsor Logosu</label>
                                        <input type="file" name="logo" class="form-control" <?= !isset($sponsor) ? 'required' : '' ?>>
                                        <?php if (isset($sponsor) && $sponsor['logo_url']): ?>
                                            <input type="hidden" name="existing_logo" value="<?= $sponsor['logo_url'] ?>">
                                            <div style="margin-top: 10px;">
                                                <img src="../<?= $sponsor['logo_url'] ?>" alt="Mevcut Logo" style="max-width: 200px;">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <?= isset($sponsor) ? 'Güncelle' : 'Ekle' ?>
                                    </button>
                                    <?php if (isset($sponsor)): ?>
                                        <a href="admin_sponsors.php" class="btn btn-secondary">İptal</a>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Sponsor Listesi</h3>
                            </div>
                            <div class="card-body">
                                <table class="league-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Logo</th>
                                            <th>Sponsor Adı</th>
                                            <th>Web Sitesi</th>
                                            <th>Sıra</th>
                                            <th>İşlemler</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sponsors as $sponsor): ?>
                                        <tr>
                                            <td><?= $sponsor['id'] ?></td>
                                            <td><img src="../<?= $sponsor['logo_url'] ?>" alt="<?= $sponsor['name'] ?>" style="max-width: 60px;"></td>
                                            <td><?= $sponsor['name'] ?></td>
                                            <td><a href="<?= $sponsor['website_url'] ?>" target="_blank"><?= $sponsor['website_url'] ?></a></td>
                                            <td><?= $sponsor['display_order'] ?></td>
                                            <td>
                                                <a href="admin_sponsors.php?edit=<?= $sponsor['id'] ?>" class="btn btn-sm btn-primary">Düzenle</a>
                                                <a href="admin_sponsors.php?delete=<?= $sponsor['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bu sponsoru silmek istediğinize emin misiniz?')">Sil</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>