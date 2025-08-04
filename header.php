<header>
    <div class="container header-container">
        <div class="logo">
            <i class="fas fa-futbol fa-2x" style="color: #dc2626;"></i>
            <h1>Futbol İstatistik</h1>
        </div>
        
        <nav>
            <ul>
                <li><a href="index.php" class="active" id="nav-home"><i class="fas fa-home"></i> Anasayfa</a></li>
                <li><a href="index.php#league-table" id="nav-league"><i class="fas fa-table"></i> Puan Durumu</a></li>
                <li><a href="teams.php" id="nav-teams"><i class="fas fa-users"></i> Takımlar</a></li>
                <li><a href="players.php" id="nav-players"><i class="fas fa-running"></i> Oyuncular</a></li>
                <li><a href="matches.php" id="nav-matches"><i class="fas fa-futbol"></i> Maçlar</a></li>
                <li><a href="lig10nedir.php" id="nav-about"><i class="fas fa-info-circle"></i> Lig10 Nedir?</a></li>
                <li><a href="kurallar.php" id="nav-rules"><i class="fas fa-book"></i> KURALLAR</a></li>
                <li><a href="iletisim.php" id="nav-contact"><i class="fas fa-envelope"></i> İLETİŞİM</a></li>
            </ul>
        </nav>
    </div>
</header>

<script>
// Aktif menü öğesini güncelleme
document.addEventListener('DOMContentLoaded', function() {
    const path = window.location.pathname.split('/').pop();
    const hash = window.location.hash;
    
    // Tüm menü öğelerini resetle
    document.querySelectorAll('nav a').forEach(link => {
        link.classList.remove('active');
    });
    
    // Aktif sayfayı belirle
    if (path === 'index.php' || path === '') {
        if (hash === '#league-table') {
            document.getElementById('nav-league').classList.add('active');
        } else {
            document.getElementById('nav-home').classList.add('active');
        }
    } else if (path === 'teams.php') {
        document.getElementById('nav-teams').classList.add('active');
    } else if (path === 'players.php') {
        document.getElementById('nav-players').classList.add('active');
    } else if (path === 'matches.php') {
        document.getElementById('nav-matches').classList.add('active');
    } else if (path === 'lig10nedir.php') {
        document.getElementById('nav-about').classList.add('active');
    } else if (path === 'kurallar.php') {
        document.getElementById('nav-rules').classList.add('active');
    } else if (path === 'iletisim.php') {
        document.getElementById('nav-contact').classList.add('active');
    }
    
    // Puan Durumu linkine tıklama olayı ekle
    document.getElementById('nav-league').addEventListener('click', function(e) {
        // Tüm menü öğelerini resetle
        document.querySelectorAll('nav a').forEach(link => {
            link.classList.remove('active');
        });
        
        // Puan Durumu'nu aktif yap
        this.classList.add('active');
        
        // Anasayfa zaten yüklüyse, sadece scroll yap
        if (path === 'index.php' || path === '') {
            e.preventDefault();
            const target = document.getElementById('league-table');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        }
    });
});
</script>