<?php
session_start();
include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Kullanıcı adı kontrolü
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if($stmt->rowCount() > 0) {
        $error = "Bu kullanıcı adı zaten alınmış!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        if($stmt->execute([$username, $password])) {
            $_SESSION['success'] = "Kayıt başarılı! Giriş yapabilirsiniz.";
            header('Location: login.php');
            exit;
        } else {
            $error = "Kayıt sırasında bir hata oluştu!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="card" style="max-width: 500px; margin: 0 auto;">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-plus"></i> Kayıt Ol</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                        <div class="alert" style="background: var(--danger); color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Kullanıcı Adı</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Şifre</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Şifre Tekrar</label>
                            <input type="password" name="password_confirm" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Kayıt Ol</button>
                    </form>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <p>Zaten hesabınız var mı? <a href="login.php">Giriş Yapın</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>