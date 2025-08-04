<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Futbol İstatistik - Ana Sayfa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        
        /* Sponsor Banner */
        .sponsor-banner {
            background: linear-gradient(90deg, #1e3a8a, #dc2626);
            padding: 50px 0;
            text-align: center;
            margin-top: 60px;
            position: relative;
            overflow: hidden;
        }
        
        .sponsor-banner h2 {
            font-size: 2.8rem;
            margin-bottom: 15px;
            color: white;
        }
        
        .sponsor-banner p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Sponsorlar */
        .sponsors {
            padding: 60px 0;
            background: rgba(15, 23, 42, 0.9);
        }
        
        .sponsor-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            align-items: center;
        }
        
        .sponsor-item {
            background: white;
            border-radius: 12px;
            padding: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 160px;
            transition: all 0.4s ease;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            overflow: hidden;
            position: relative;
        }
        
        .sponsor-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #1e3a8a, #dc2626);
        }
        
        .sponsor-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }
        
        .sponsor-item img {
            max-width: 100%;
            max-height: 100px;
            transition: transform 0.3s ease;
        }
        
        .sponsor-item:hover img {
            transform: scale(1.05);
        }
        
        .sponsor-item.empty {
            background: rgba(255, 255, 255, 0.1);
            border: 2px dashed rgba(255, 255, 255, 0.3);
        }
        
        @media (max-width: 992px) {
            .sponsor-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 576px) {
            .sponsor-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Futbol Dünyasının En Kapsamlı İstatistik Platformu</h2>
                <p>Maç istatistikleri, canlı skorlar, puan durumu ve oyuncu performansları tek platformda!</p>
                <div class="hero-buttons">
                    <a href="#live-matches" class="btn btn-primary"><i class="fas fa-fire"></i> Canlı Maçları İzle</a>
                    <a href="#league-table" class="btn btn-secondary"><i class="fas fa-chart-bar"></i> İstatistikleri Keşfet</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="live-matches">
        <div class="container">
            <div class="section-header">
                <h2>Canlı Maçlar</h2>
                <p>Şu anda devam eden maçlardan anlık güncellemeler</p>
            </div>
            
            <div class="grid">
                <?php
                $liveMatches = $conn->prepare("SELECT m.*, ht.name AS home_team, at.name AS away_team 
                                              FROM matches m
                                              JOIN teams ht ON m.home_team_id = ht.id
                                              JOIN teams at ON m.away_team_id = at.id
                                              WHERE m.is_live = 1
                                              ORDER BY match_date DESC");
                $liveMatches->execute();
                
                while($match = $liveMatches->fetch(PDO::FETCH_ASSOC)):
                ?>
                <div class="card live-match">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-fire" style="color: #dc2626;"></i> Süper Lig - <?= date('W', strtotime($match['match_date'])) ?>. Hafta</h3>
                    </div>
                    <div class="card-body">
                        <div class="match-teams">
                            <div class="team">
                                <div class="team-logo"><?= substr($match['home_team'], 0, 2) ?></div>
                                <div class="team-name"><?= $match['home_team'] ?></div>
                            </div>
                            <div class="match-score"><?= $match['home_score'] ?> - <?= $match['away_score'] ?></div>
                            <div class="team">
                                <div class="team-logo"><?= substr($match['away_team'], 0, 2) ?></div>
                                <div class="team-name"><?= $match['away_team'] ?></div>
                            </div>
                        </div>
                        
                        <div class="match-events">
                            <?php
                            $events = $conn->prepare("SELECT * FROM match_events WHERE match_id = ? ORDER BY minute DESC");
                            $events->execute([$match['id']]);
                            while($event = $events->fetch(PDO::FETCH_ASSOC)):
                                $event_types = [
                                    'gol' => '⚽',
                                    'sarı_kart' => '🟨',
                                    'kırmızı_kart' => '🟥',
                                    'sakatlık' => '🏥',
                                    'asist' => '🥅'
                                ];
                            ?>
                            <div class="event">
                                <div class="event-time"><?= $event['minute'] ?>'</div>
                                <div class="event-desc"><?= $event_types[$event['event_type']] ?> <?= getPlayerName($event['player_id']) ?></div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <?php if($match['youtube_link']): ?>
                        <div style="margin-top: 20px; text-align: center;">
                            <a href="<?= $match['youtube_link'] ?>" target="_blank" class="btn btn-secondary" style="width: 100%;">
                                <i class="fab fa-youtube"></i> Maçı İzle
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-video"></i> Son Maç Özetleri</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        $recentMatches = $conn->prepare("SELECT m.*, ht.name AS home_team, at.name AS away_team 
                                                        FROM matches m
                                                        JOIN teams ht ON m.home_team_id = ht.id
                                                        JOIN teams at ON m.away_team_id = at.id
                                                        WHERE m.youtube_link IS NOT NULL
                                                        ORDER BY match_date DESC LIMIT 3");
                        $recentMatches->execute();
                        
                        while($match = $recentMatches->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <div class="video-item" style="margin-bottom: 15px;">
                            <div style="display: flex; gap: 15px; align-items: center;">
                                <div style="background: #dc2626; width: 70px; height: 40px; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fab fa-youtube" style="font-size: 1.5rem; color: white;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 600;"><?= $match['home_team'] ?> <?= $match['home_score'] ?>-<?= $match['away_score'] ?> <?= $match['away_team'] ?></div>
                                    <div style="font-size: 0.9rem; color: var(--gray);"><?= date('d.m.Y', strtotime($match['match_date'])) ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        
                        <div style="margin-top: 20px; text-align: center;">
                            <a href="matches.php" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-play-circle"></i> Tüm Maçları Gör
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="league-table">
        <div class="container">
            <div class="section-header">
                <h2>Süper Lig Puan Durumu</h2>
                <p>2023-2024 Sezonu Süper Lig Puan Tablosu</p>
            </div>
            
            <div class="table-responsive">
                <table class="league-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>Takım</th>
                            <th>O</th>
                            <th>G</th>
                            <th>B</th>
                            <th>M</th>
                            <th>A</th>
                            <th>Y</th>
                            <th>Av</th>
                            <th>P</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $teams = $conn->prepare("SELECT t.*, 
                            (SELECT COUNT(*) FROM matches WHERE home_team_id = t.id OR away_team_id = t.id) AS played,
                            (SELECT COUNT(*) FROM matches WHERE (home_team_id = t.id AND home_score > away_score) OR (away_team_id = t.id AND away_score > home_score)) AS won,
                            (SELECT COUNT(*) FROM matches WHERE home_score = away_score AND (home_team_id = t.id OR away_team_id = t.id)) AS drawn,
                            (SELECT COUNT(*) FROM matches WHERE (home_team_id = t.id AND home_score < away_score) OR (away_team_id = t.id AND away_score < home_score)) AS lost,
                            (SELECT SUM(home_score) FROM matches WHERE home_team_id = t.id) + (SELECT SUM(away_score) FROM matches WHERE away_team_id = t.id) AS goals_for,
                            (SELECT SUM(away_score) FROM matches WHERE home_team_id = t.id) + (SELECT SUM(home_score) FROM matches WHERE away_team_id = t.id) AS goals_against
                            FROM teams t
                            ORDER BY (won*3 + drawn) DESC, (goals_for - goals_against) DESC");
                        $teams->execute();
                        
                        $rank = 1;
                        while($team = $teams->fetch(PDO::FETCH_ASSOC)):
                            $points = ($team['won'] * 3) + $team['drawn'];
                            $goal_diff = $team['goals_for'] - $team['goals_against'];
                        ?>
                        <tr>
                            <td><?= $rank++ ?></td>
                            <td>
                                <div class="team-row">
                                    <div class="team-logo-sm"><?= substr($team['name'], 0, 2) ?></div>
                                    <a href="team.php?id=<?= $team['id'] ?>"><?= $team['name'] ?></a>
                                </div>
                            </td>
                            <td><?= $team['played'] ?></td>
                            <td><?= $team['won'] ?></td>
                            <td><?= $team['drawn'] ?></td>
                            <td><?= $team['lost'] ?></td>
                            <td><?= $team['goals_for'] ?></td>
                            <td><?= $team['goals_against'] ?></td>
                            <td><?= $goal_diff > 0 ? '+' : '' ?><?= $goal_diff ?></td>
                            <td style="font-weight: 700;"><?= $points ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Gol Krallığı</h2>
                <p>Ligde öne çıkan oyuncuların performans istatistikleri</p>
            </div>
            
            <div class="player-stats-grid">
                <?php
                $topScorers = $conn->prepare("SELECT p.id, p.name, p.photo, t.name AS team_name, 
                                           (SELECT COUNT(*) FROM match_events 
                                            WHERE player_id = p.id AND event_type = 'gol') AS goals
                                           FROM players p
                                           JOIN teams t ON p.team_id = t.id
                                           ORDER BY goals DESC LIMIT 6");
                $topScorers->execute();
                
                while($player = $topScorers->fetch(PDO::FETCH_ASSOC)):
                ?>
                <div class="player-card">
                    <div class="player-photo">
                        <?php if($player['photo']): ?>
                            <img src="<?= $player['photo'] ?>" alt="<?= $player['name'] ?>" style="width:100%;border-radius:50%;">
                        <?php else: ?>
                            <i class="fas fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <div class="player-info">
                        <div class="player-name"><?= $player['name'] ?></div>
                        <div class="player-team">
                            <i class="fas fa-users"></i> <?= $player['team_name'] ?>
                        </div>
                    </div>
                    <div class="player-stats">
                        <div class="player-stat">
                            <div class="stat-value"><?= $player['goals'] ?: 0 ?></div>
                            <div class="stat-label">Gol</div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="players.php" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> Tüm Oyuncuları Gör
                </a>
            </div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if(window.location.hash === '#league-table') {
            const target = document.getElementById('league-table');
            if (target) {
                setTimeout(() => {
                    target.scrollIntoView({ behavior: 'smooth' });
                }, 100);
            }
        }
    });
    </script>
    
  <!-- Sponsor Banner -->
    <div class="sponsor-banner">
        <div class="container">
            <h2>Değerli Sponsorlarımız</h2>
            <p>Spor dünyasının öncü markaları ile birlikte çalışıyoruz</p>
        </div>
    </div>

    <!-- Sponsorlar -->
    <section class="sponsors">
        <div class="container">
            <div class="sponsor-grid">
                <?php
                $sponsors = $conn->query("SELECT * FROM sponsors ORDER BY display_order LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($sponsors as $sponsor) {
                    echo '<a href="' . $sponsor['website_url'] . '" target="_blank" class="sponsor-item">';
                    echo '<img src="' . $sponsor['logo_url'] . '" alt="' . $sponsor['name'] . '">';
                    echo '</a>';
                }
                
                // Eğer 8'den az sponsor varsa boş kutular ekle
                $emptySlots = 8 - count($sponsors);
                for ($i = 0; $i < $emptySlots; $i++) {
                    echo '<div class="sponsor-item empty"></div>';
                }
                ?>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>