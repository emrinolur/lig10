<?php 
require_once 'check_admin.php';

$contents = $conn->query("SELECT * FROM site_content");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İçerik Yönetimi - Admin Panel</title>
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
                    <div class="admin-title">Site İçerik Yönetimi</div>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">İçerik Listesi</h2>
                        
                        <table class="league-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Sayfa</th>
                                    <th>Başlık</th>
                                    <th>Son Güncelleme</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($content = $contents->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?= $content['id'] ?></td>
                                    <td><?= $content['page'] ?></td>
                                    <td><?= $content['title'] ?></td>
                                    <td><?= date('d.m.Y H:i', strtotime($content['updated_at'])) ?></td>
                                    <td>
                                        <a href="edit_content.php?id=<?= $content['id'] ?>" class="btn btn-primary btn-sm">Düzenle</a>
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