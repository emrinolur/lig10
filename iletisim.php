<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>İletişim</h2>
                <p>Bize ulaşın, sorularınızı yanıtlayalım</p>
            </div>
            
            <div class="grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">İletişim Bilgileri</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        $contact = $conn->query("SELECT content FROM site_content WHERE page = 'iletisim'")->fetchColumn();
                        echo $contact ?: '
                        <ul class="footer-links">
                            <li><i class="fas fa-map-marker-alt"></i> İstanbul, Türkiye</li>
                            <li><i class="fas fa-phone"></i> +90 212 555 1212</li>
                            <li><i class="fas fa-envelope"></i> info@futbolistatistik.com</li>
                        </ul>';
                        ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Mesaj Gönderin</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <input type="text" name="name" class="form-control" placeholder="Adınız Soyadınız" required>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" class="form-control" placeholder="E-posta Adresiniz" required>
                            </div>
                            <div class="form-group">
                                <textarea name="message" class="form-control" rows="5" placeholder="Mesajınız" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Gönder</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>