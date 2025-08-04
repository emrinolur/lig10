<?php
require_once 'check_admin.php';

if(!isset($_GET['id'])) {
    header('Location: teams.php');
    exit;
}

$team_id = $_GET['id'];
$team = $conn->query("SELECT * FROM teams WHERE id = $team_id")->fetch(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $founded_year = $_POST['founded_year'];
    $stadium = $_POST['stadium'];
    $logo = $_POST['logo'];
    
    $stmt = $conn->prepare("UPDATE teams SET name = ?, founded_year = ?, stadium = ?, logo = ? WHERE id = ?");
    $stmt->execute([$name, $founded_year, $stadium, $logo, $team_id]);
    
    $_SESSION['success'] = "Takım başarıyla güncellendi!";
    header("Location: teams.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takım Düzenle - Admin Panel</title>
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
                    <div class="admin-title">Takım Düzenle: <?= htmlspecialchars($team['name']) ?></div>
                    <a href="teams.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri Dön</a>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label>Takım Adı</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($team['name']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Kuruluş Yılı</label>
                                <input type="number" name="founded_year" class="form-control" value="<?= htmlspecialchars($team['founded_year']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Stadyum</label>
                                <input type="text" name="stadium" class="form-control" value="<?= htmlspecialchars($team['stadium']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Logo URL</label>
                                <input type="url" name="logo" class="form-control" value="<?= htmlspecialchars($team['logo']) ?>">
                                <?php if($team['logo']): ?>
                                    <img src="<?= $team['logo'] ?>" alt="Takım Logo" style="max-width: 100px; margin-top: 10px;">
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Güncelle</button>
                        </form>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>