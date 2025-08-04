<aside class="admin-sidebar">
    <ul class="admin-menu">
        <li><a href="index.php" id="nav-dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="teams.php" id="nav-teams"><i class="fas fa-users"></i> Takım Yönetimi</a></li>
        <li><a href="players.php" id="nav-players"><i class="fas fa-running"></i> Oyuncu Yönetimi</a></li>
        <li><a href="matches.php" id="nav-matches"><i class="fas fa-futbol"></i> Maç Yönetimi</a></li>
        <li><a href="live_matches.php" id="nav-live"><i class="fas fa-fire"></i> Canlı Maçlar</a></li>
        <li><a href="content_list.php" id="nav-content"><i class="fas fa-file-alt"></i> Sayfa İçerikleri</a></li>
        <li><a href="users.php" id="nav-users"><i class="fas fa-user-cog"></i> Kullanıcılar</a></li>
        <li><a href="settings.php" id="nav-settings"><i class="fas fa-cog"></i> Site Ayarları</a></li>
        <!-- Yeni sponsor menüsü -->
        <li>
            <a href="admin_sponsors.php" id="nav-sponsors" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_sponsors.php' ? 'active' : '' ?>">
                <i class="fas fa-handshake"></i> Sponsorlar
            </a>
        </li>
    </ul>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const path = window.location.pathname.split('/').pop();
    
    // Tüm menü öğelerini resetle
    document.querySelectorAll('.admin-menu a').forEach(link => {
        link.classList.remove('active');
    });
    
    // Sayfa eşleme tablosu
    const pageMap = {
        'index.php': 'nav-dashboard',
        'teams.php': 'nav-teams',
        'add_team.php': 'nav-teams',
        'edit_team.php': 'nav-teams',
        'players.php': 'nav-players',
        'add_player.php': 'nav-players',
        'edit_player.php': 'nav-players',
        'matches.php': 'nav-matches',
        'add_match.php': 'nav-matches',
        'edit_match.php': 'nav-matches',
        'live_matches.php': 'nav-live',
        'live_match.php': 'nav-live',
        'content_list.php': 'nav-content',
        'edit_content.php': 'nav-content',
        'users.php': 'nav-users',
        'add_user.php': 'nav-users',
        'edit_user.php': 'nav-users',
        'settings.php': 'nav-settings',
        'admin_sponsors.php': 'nav-sponsors' // Yeni eklenen
    };
    
    // Aktif sayfayı belirle
    if (pageMap[path]) {
        document.getElementById(pageMap[path]).classList.add('active');
    } else {
        // Varsayılan olarak dashboard'u aktif yap
        document.getElementById('nav-dashboard').classList.add('active');
    }
});
</script>