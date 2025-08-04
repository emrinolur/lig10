<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php 
include '../config.php';
checkAdminSession(); // Oturum kontrolü
?>

<header>
    <div class="container header-container">
        <div class="logo">
            <i class="fas fa-futbol fa-2x" style="color: #dc2626;"></i>
            <h1>Futbol İstatistik <span style="font-size: 1rem;">| Yönetim Paneli</span></h1>
        </div>
        
        <div class="user-actions">
            <span style="margin-right: 15px;">Hoş geldiniz, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="../logout.php" class="btn btn-secondary"><i class="fas fa-sign-out-alt"></i> Çıkış Yap</a>
        </div>
    </div>
</header>