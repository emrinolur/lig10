<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lig10 Nedir? - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Lig10 Nedir?</h2>
                <p>Futbol tahmin oyunu hakkında bilmeniz gerekenler</p>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php
                    $about = $conn->query("SELECT content FROM site_content WHERE page = 'lig10nedir'")->fetchColumn();
                    echo $about ?: '<p>İçerik yükleniyor...</p>';
                    ?>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>