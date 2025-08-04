<?php 
// Oturum kontrolü
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: ../login.php');
    exit;
}

include '../config.php';

// Kullanıcı ekleme
if(isset($_POST['add_user'])) {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, is_admin) 
                           VALUES (:username, :password, :is_admin)");
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':is_admin', $is_admin, PDO::PARAM_INT);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Kullanıcı başarıyla eklendi!";
    } else {
        $error = "Kullanıcı eklenirken bir hata oluştu!";
    }
}

// Kullanıcı silme
if(isset($_GET['delete'])) {
    $id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    
    if ($id && $id != $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if($stmt->execute()) {
            $_SESSION['success'] = "Kullanıcı başarıyla silindi!";
        } else {
            $error = "Kullanıcı silinirken bir hata oluştu!";
        }
    } else {
        $error = "Geçersiz işlem veya kendi kullanıcınızı silemezsiniz!";
    }
}

$stmt = $conn->query("SELECT * FROM users ORDER BY is_admin DESC, username");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Yönetimi - Futbol İstatistik</title>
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
                    <div class="admin-title">Kullanıcı Yönetimi</div>
                </div>
                
                <div class="admin-content">
                    <?php include 'admin_sidebar.php'; ?>
                    
                    <main class="admin-main">
                        <h2 class="admin-section-title">Kullanıcılar</h2>
                        
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        
                        <div class="card user-form-card">
                            <div class="card-header">
                                <h3 class="card-title">Yeni Kullanıcı Ekle</h3>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Kullanıcı Adı</label>
                                            <input type="text" name="username" class="form-control" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Şifre</label>
                                            <input type="password" name="password" class="form-control" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="is_admin" value="1"> 
                                            <span>Admin Yetkisi</span>
                                        </label>
                                    </div>
                                    
                                    <button type="submit" name="add_user" class="btn btn-primary">Kullanıcı Ekle</button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="league-table user-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Kullanıcı Adı</th>
                                        <th>Yetki</th>
                                        <th>İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($users as $user): ?>
                                    <tr>
                                        <td><?= $user['id'] ?></td>
                                        <td><?= htmlspecialchars($user['username']) ?></td>
                                        <td>
                                            <?php if($user['is_admin']): ?>
                                                <span class="badge badge-admin">Admin</span>
                                            <?php else: ?>
                                                <span class="badge badge-user">Kullanıcı</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                                                <a href="?delete=<?= $user['id'] ?>" class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?')">
                                                    <i class="fas fa-trash"></i> Sil
                                                </a>
                                            <?php else: ?>
                                                <span class="current-user">Mevcut kullanıcı</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </section>
</body>
</html>