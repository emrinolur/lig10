<?php 
require_once 'check_admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $content = $_POST['content'];
    
    $stmt = $conn->prepare("UPDATE site_content SET content = ? WHERE id = ?");
    $stmt->execute([$content, $id]);
    
    $_SESSION['success'] = "İçerik başarıyla güncellendi!";
    header("Location: edit_content.php?id=$id");
    exit;
}

$id = $_GET['id'] ?? 0;
$content = $conn->query("SELECT * FROM site_content WHERE id = $id")->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İçerik Düzenle - Admin Panel</title>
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
                    <div class="admin-title">İçerik Düzenle: <?= htmlspecialchars($content['title']) ?></div>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $content['id'] ?>">
                            
                            <div class="form-group">
                                <label>İçerik</label>
                                <textarea name="content" id="editor" rows="20" class="form-control"><?= htmlspecialchars($content['content']) ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Güncelle</button>
                        </form>
                    </main>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Güncel CKEditor 4.25.1 LTS -->
    <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor', {
            toolbar: [
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList'] },
                { name: 'links', items: ['Link', 'Unlink'] },
                { name: 'tools', items: ['Maximize'] }
            ],
            // Güvenlik ayarları
            allowedContent: true,
            removeButtons: 'Source',
            extraAllowedContent: '*(*);*{*}',
            // XSS koruması
            htmlEncodeOutput: true,
            entities: true,
            basicEntities: true,
            entities_greek: true,
            entities_latin: true,
            entities_additional: ''
        });
    </script>
</body>
</html>