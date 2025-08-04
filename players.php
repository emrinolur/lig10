<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oyuncular - Futbol İstatistik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .search-container {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }
        
        .search-box input {
            width: 100%;
            padding: 12px 20px;
            padding-left: 45px;
            border-radius: 6px;
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 1rem;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }
        
        .filters {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-group {
            min-width: 200px;
        }
        
        .filter-group select {
            width: 100%;
            padding: 12px 15px;
            border-radius: 6px;
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 1rem;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 10px;
        }
        
        .pagination a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 6px;
            background: rgba(30, 41, 59, 0.7);
            color: white;
            text-decoration: none;
            font-weight: 600;
        }
        
        .pagination a.active {
            background: var(--primary);
        }
        
        .pagination a:hover:not(.active) {
            background: rgba(30, 58, 138, 0.5);
        }
        
        .player-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .player-card {
            display: flex;
            flex-direction: column;
            background: rgba(30, 41, 59, 0.7);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: 100%;
        }
        
        .player-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(220, 38, 38, 0.2);
        }
        
        .player-photo-container {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }
        
        .player-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            overflow: hidden;
        }
        
        .player-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .player-info {
            padding: 20px;
            flex: 1;
        }
        
        .player-name {
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 10px;
        }
        
        .player-team {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .player-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .player-stat {
            text-align: center;
            background: rgba(15, 23, 42, 0.5);
            padding: 12px;
            border-radius: 8px;
        }
        
        .stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--secondary);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--gray);
        }
        
        .player-meta {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .player-meta div {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        @media (max-width: 768px) {
            .player-grid {
                grid-template-columns: 1fr;
            }
            
            .search-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Oyuncular</h2>
                <p>Süper Lig'de oynayan tüm oyuncular ve istatistikleri</p>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="search-container">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Oyuncu ara...">
                        </div>
                        
                        <div class="filters">
                            <div class="filter-group">
                                <select id="teamFilter">
                                    <option value="">Tüm Takımlar</option>
                                    <?php
                                    $teams = $conn->query("SELECT * FROM teams ORDER BY name");
                                    while($team = $teams->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<option value='{$team['id']}'>{$team['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="filter-group">
                                <select id="positionFilter">
                                    <option value="">Tüm Pozisyonlar</option>
                                    <option value="Kaleci">Kaleci</option>
                                    <option value="Defans">Defans</option>
                                    <option value="Orta Saha">Orta Saha</option>
                                    <option value="Forvet">Forvet</option>
                                </select>
                            </div>
                            
                            <div class="filter-group">
                                <select id="sortBy">
                                    <option value="name">İsme Göre (A-Z)</option>
                                    <option value="goals">Gol Sayısı</option>
                                    <option value="assists">Asist Sayısı</option>
                                    <option value="matches">Maç Sayısı</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="player-grid" id="playersContainer">
                <?php
                $players = $conn->prepare("SELECT p.*, t.name AS team_name, 
                                        (SELECT COUNT(*) FROM match_events WHERE player_id = p.id AND event_type = 'gol') AS goals,
                                        (SELECT COUNT(*) FROM match_events WHERE player_id = p.id AND event_type = 'asist') AS assists,
                                        (SELECT COUNT(*) FROM match_events WHERE player_id = p.id) AS total_matches
                                        FROM players p
                                        JOIN teams t ON p.team_id = t.id
                                        ORDER BY p.name");
                $players->execute();
                
                while($player = $players->fetch(PDO::FETCH_ASSOC)):
                    $birthDate = new DateTime($player['birth_date']);
                    $today = new DateTime();
                    $age = $today->diff($birthDate)->y;
                ?>
                        <div class="player-card" data-team="<?= $player['team_id'] ?>" data-position="<?= $player['position'] ?>">
                            <div class="player-photo-container">
                                <div class="player-photo">
                                    <?php if($player['photo']): ?>
                                        <img src="<?= $player['photo'] ?>" alt="<?= $player['name'] ?>">
                                    <?php else: ?>
                                        <i class="fas fa-user"></i>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="player-info">
                                <div class="player-name"><?= $player['name'] ?></div>
                                <div class="player-team">
                                    <i class="fas fa-users"></i> <?= $player['team_name'] ?>
                                </div>
                                
                                <div class="player-meta">
                                    <div>
                                        <i class="fas fa-tshirt"></i> <?= $player['position'] ?>
                                    </div>
                                    <div>
                                        <i class="fas fa-birthday-cake"></i> <?= $age ?> yaş
                                    </div>
                                    <div>
                                        <i class="fas fa-ruler"></i> <?= $player['height'] ?> cm
                                    </div>
                                </div>
                                
                                <div class="player-stats">
                                    <div class="player-stat">
                                        <div class="stat-value"><?= $player['total_matches'] ?></div>
                                        <div class="stat-label">Maç</div>
                                    </div>
                                    <div class="player-stat">
                                        <div class="stat-value"><?= $player['goals'] ?></div>
                                        <div class="stat-label">Gol</div>
                                    </div>
                                    <div class="player-stat">
                                        <div class="stat-value"><?= $player['assists'] ?></div>
                                        <div class="stat-label">Asist</div>
                                    </div>
                                    <div class="player-stat">
                                        <div class="stat-value"><?= $player['height'] ?></div>
                                        <div class="stat-label">Boy (cm)</div>
                                    </div>
                                </div>
                                
                                <a href="player.php?id=<?= $player['id'] ?>" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                                    <i class="fas fa-arrow-right"></i> Profili Görüntüle
                                </a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="pagination">
                        <a href="#" class="active">1</a>
                        <a href="#">2</a>
                        <a href="#">3</a>
                        <a href="#"><i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
    
    <script>
        // Filtreleme ve arama fonksiyonları
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const teamFilter = document.getElementById('teamFilter');
            const positionFilter = document.getElementById('positionFilter');
            const sortBy = document.getElementById('sortBy');
            const playersContainer = document.getElementById('playersContainer');
            const playerCards = playersContainer.querySelectorAll('.player-card');
            
            // Filtreleme fonksiyonu
            function filterPlayers() {
                const searchTerm = searchInput.value.toLowerCase();
                const teamValue = teamFilter.value;
                const positionValue = positionFilter.value;
                
                playerCards.forEach(card => {
                    const playerName = card.querySelector('.player-name').textContent.toLowerCase();
                    const playerTeam = card.dataset.team;
                    const playerPosition = card.dataset.position;
                    
                    const matchesSearch = playerName.includes(searchTerm);
                    const matchesTeam = teamValue ? playerTeam === teamValue : true;
                    const matchesPosition = positionValue ? playerPosition === positionValue : true;
                    
                    if (matchesSearch && matchesTeam && matchesPosition) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
            
            // Sıralama fonksiyonu
            function sortPlayers() {
                const sortValue = sortBy.value;
                const cards = Array.from(playerCards);
                
                cards.sort((a, b) => {
                    if (sortValue === 'name') {
                        const nameA = a.querySelector('.player-name').textContent;
                        const nameB = b.querySelector('.player-name').textContent;
                        return nameA.localeCompare(nameB);
                    } else if (sortValue === 'goals') {
                        const goalsA = parseInt(a.querySelector('.player-stat:nth-child(2) .stat-value').textContent);
                        const goalsB = parseInt(b.querySelector('.player-stat:nth-child(2) .stat-value').textContent);
                        return goalsB - goalsA;
                    } else if (sortValue === 'assists') {
                        const assistsA = parseInt(a.querySelector('.player-stat:nth-child(3) .stat-value').textContent);
                        const assistsB = parseInt(b.querySelector('.player-stat:nth-child(3) .stat-value').textContent);
                        return assistsB - assistsA;
                    } else if (sortValue === 'matches') {
                        const matchesA = parseInt(a.querySelector('.player-stat:first-child .stat-value').textContent);
                        const matchesB = parseInt(b.querySelector('.player-stat:first-child .stat-value').textContent);
                        return matchesB - matchesA;
                    }
                    return 0;
                });
                
                // Sıralanmış kartları container'a ekle
                playersContainer.innerHTML = '';
                cards.forEach(card => playersContainer.appendChild(card));
            }
            
            // Event listeners
            searchInput.addEventListener('input', filterPlayers);
            teamFilter.addEventListener('change', filterPlayers);
            positionFilter.addEventListener('change', filterPlayers);
            sortBy.addEventListener('change', sortPlayers);
            
            // İlk yüklemede sırala
            sortPlayers();
        });
    </script>
</body>
</html>