<?php
session_start();
require_once 'auth.php';
require_once __DIR__ . '/../includes/db.php';

// Récupérer le profil
$profil = $pdo->query("SELECT * FROM profil LIMIT 1")->fetch();

// Récupérer les compétences
$skills = $pdo->query("SELECT * FROM skills ORDER BY niveau DESC LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="../public/style.css">
    <link rel="stylesheet" href="../public/admin.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #1a1a1a;
            color: #fff;
        }

        header {
            background: #222;
            padding: 20px;
            border-bottom: 3px solid #ff7a00;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: #ff7a00;
            text-decoration: none;
            font-size: 2rem;
        }

        header a:hover {
            color: #fff;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .profile-hero {
            position: relative;
            height: 300px;
            background: linear-gradient(135deg, #ff7a00 0%, #ffa500 100%);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 80px;
        }

        .profile-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
            margin-top: -80px;
            position: relative;
            z-index: 10;
        }

        .profile-card {
            background: #222;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 30px;
            align-items: start;
            border-left: 5px solid #ff7a00;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid #ff7a00;
            object-fit: cover;
            box-shadow: 0 5px 20px rgba(255, 122, 0, 0.3);
            background: #333;
        }

        .profile-info h1 {
            margin: 0 0 5px 0;
            color: #ff7a00;
            font-size: 2.5rem;
        }

        .profile-info .subtitle {
            color: #fff;
            font-size: 1.2rem;
            margin: 0 0 20px 0;
            font-weight: 500;
        }

        .profile-info .bio {
            color: #ccc;
            line-height: 1.6;
            margin: 20px 0;
            max-width: 600px;
        }

        .profile-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
            font-size: 0.95rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #aaa;
        }

        .meta-item a {
            color: #ff7a00;
            text-decoration: none;
        }

        .meta-item a:hover {
            text-decoration: underline;
        }

        .profile-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        /* Buttons use centralized rules from ../public/style.css */

        .skills-section {
            margin-top: 60px;
            padding-top: 40px;
            border-top: 2px solid #333;
        }

        .skills-section h2 {
            color: #ff7a00;
            margin-bottom: 30px;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .skill-card {
            background: #222;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #ff7a00;
        }

        .skill-card strong {
            color: #fff;
            display: block;
            margin-bottom: 10px;
        }

        .progress-bar {
            background: #333;
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(90deg, #ff7a00 0%, #ffa500 100%);
            height: 100%;
            transition: width 0.3s;
        }

        .nav-buttons {
            text-align: center;
            margin-top: 40px;
            padding-top: 40px;
            border-top: 2px solid #333;
        }

        .nav-buttons a {
            display: inline-block;
            margin: 0 10px;
            color: #ff7a00;
            text-decoration: none;
            font-weight: 600;
        }

        .nav-buttons a:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            margin-top: 60px;
        }

        @media (max-width: 768px) {
            .profile-card {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .profile-photo {
                margin: 0 auto;
            }

            .profile-info h1 {
                font-size: 1.8rem;
            }

            .profile-hero {
                height: 200px;
            }

            .profile-container {
                margin-top: -60px;
            }

            .profile-buttons {
                justify-content: center;
            }

            .profile-meta {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <a href="dashboard.php">←</a>
        <div style="flex: 1; text-align: center; color: #ff7a00; font-weight: bold;">Admin</div>
        <div></div>
    </header>

    <!-- Photo de couverture -->
    <div class="profile-hero">
        <?php if (!empty($profil['photo_couverture'])): ?>
            <?php 
                $cover_src = $profil['photo_couverture'];
                if (strpos($cover_src, 'http') === false) {
                    $cover_src = '../' . $cover_src;
                }
            ?>
            <img src="<?= htmlspecialchars($cover_src) ?>" alt="Couverture">
        <?php endif; ?>
    </div>

    <!-- Profil -->
    <div class="profile-container">
        <div class="profile-card">
            <!-- Photo de profil -->
            <?php if (!empty($profil['photo_profil'])): ?>
                <?php 
                    $photo_src = $profil['photo_profil'];
                    if (strpos($photo_src, 'http') === false) {
                        $photo_src = '../' . $photo_src;
                    }
                ?>
                <img src="<?= htmlspecialchars($photo_src) ?>" alt="Photo" class="profile-photo">
            <?php else: ?>
                <div class="profile-photo" style="display: flex; align-items: center; justify-content: center; font-size: 3rem;">👤</div>
            <?php endif; ?>

            <!-- Infos -->
            <div class="profile-info">
                <h1><?= htmlspecialchars($profil['titre'] ?? 'Mon Profil') ?></h1>
                <p class="subtitle"><?= htmlspecialchars($profil['sous_titre'] ?? '') ?></p>
                
                <p class="bio"><?= nl2br(htmlspecialchars($profil['bio'] ?? '')) ?></p>

                <div class="profile-meta">
                    <?php if (!empty($profil['localisation'])): ?>
                        <div class="meta-item">📍 <?= htmlspecialchars($profil['localisation']) ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($profil['email'])): ?>
                        <div class="meta-item">✉️ <a href="mailto:<?= htmlspecialchars($profil['email']) ?>"><?= htmlspecialchars($profil['email']) ?></a></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($profil['telephone'])): ?>
                        <div class="meta-item">📱 <?= htmlspecialchars($profil['telephone']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="profile-buttons">
                    <a href="profil-edit.php" class="btn btn-primary">✏️ Éditer</a>
                    <a href="dashboard.php" class="btn btn-secondary">← Retour</a>
                    <?php if (!empty($profil['lien_cv'])): ?>
                        <a href="<?= htmlspecialchars($profil['lien_cv']) ?>" class="btn btn-secondary" target="_blank">📄 CV</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Compétences -->
        <?php if (count($skills) > 0): ?>
            <div class="skills-section">
                <h2>Compétences principales</h2>
                <div class="skills-grid">
                    <?php foreach ($skills as $skill): ?>
                        <div class="skill-card">
                            <strong><?= htmlspecialchars($skill['nom']) ?></strong>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= (int)$skill['niveau'] ?>%"></div>
                            </div>
                            <small><?= (int)$skill['niveau'] ?>%</small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Navigation -->
        <div class="nav-buttons">
            <a href="dashboard.php">← Tableau de bord</a>
            <span> | </span>
            <a href="../public/index.php">🌐 Portfolio Public</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Mon Portfolio. Tous droits réservés.</p>
    </footer>
</body>
</html>
