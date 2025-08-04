<?php
require_once 'check_admin.php';

if(!isset($_GET['id'])) {
    header('Location: players.php');
    exit;
}

$player_id = $_GET['id'];
$player = $conn->query("SELECT p.*, t.name AS team_name FROM players p JOIN teams t ON p.team_id = t.id WHERE p.id = $player_id")->fetch(PDO::FETCH_ASSOC);
$teams = $conn->query("SELECT * FROM teams ORDER BY name");

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $team_id = $_POST['team_id'];
    $position = $_POST['position'];
    $birth_date = $_POST['birth_date'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $photo = $_POST['photo'];
    
    $stmt = $conn->prepare("UPDATE players SET name = ?, team_id = ?, position = ?, birth_date = ?, height = ?, weight = ?, photo = ? WHERE id = ?");
    $stmt->execute([$name, $team_id, $position, $birth_date, $height, $weight, $photo, $player_id]);
    
    $_SESSION['success'] = "Oyuncu başarıyla güncellendi!";
    header("Location: players.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oyuncu Düzenle - Admin Panel</title>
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
                    <div class="admin-title">Oyuncu Düzenle: <?= htmlspecialchars($player['name']) ?></div>
                    <a href="players.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri Dön</a>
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
                                <label>Oyuncu Adı</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($player['name']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Takım</label>
                                <select name="team_id" class="form-control" required>
                                    <?php while($team = $teams->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?= $team['id'] ?>" <?= $team['id'] == $player['team_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($team['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Pozisyon</label>
                                <select name="position" class="form-control" required>
                                    <option value="Kaleci" <?= $player['position'] == 'Kaleci' ? 'selected' : '' ?>>Kaleci</option>
                                    <option value="Defans" <?= $player['position'] == 'Defans' ? 'selected' : '' ?>>Defans</option>
                                    <option value="Orta Saha" <?= $player['position'] == 'Orta Saha' ? 'selected' : '' ?>>Orta Saha</option>
                                    <option value="Forvet" <?= $player['position'] == 'Forvet' ? 'selected' : '' ?>>Forvet</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Doğum Tarihi</label>
                                <input type="date" name="birth_date" class="form-control" value="<?= htmlspecialchars($player['birth_date']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Boy (cm)</label>
                                <input type="number" name="height" class="form-control" value="<?= htmlspecialchars($player['height']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Kilo (kg)</label>
                                <input type="number" name="weight" class="form-control" value="<?= htmlspecialchars($player['weight']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Fotoğraf URL</label>
                                <input type="url" name="photo" class="form-control" value="<?= htmlspecialchars($player['photo']) ?>">
                                <?php if($player['photo']): ?>
                                    <img src="<?= $player['photo'] ?>" alt="Oyuncu Fotoğrafı" style="max-width: 100px; margin-top: 10px;">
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