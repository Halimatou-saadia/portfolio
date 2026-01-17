<?php
require_once 'auth.php';

// Statistiques
try {
    $projects_count = $pdo->query("SELECT COUNT(*) as count FROM projects")->fetch()['count'];
    $skills_count = $pdo->query("SELECT COUNT(*) as count FROM skills")->fetch()['count'];
    $services_count = $pdo->query("SELECT COUNT(*) as count FROM services")->fetch()['count'];
    $messages_count = $pdo->query("SELECT COUNT(*) as count FROM messages")->fetch()['count'];
} catch (PDOException $e) {
    $projects_count = $skills_count = $services_count = $messages_count = 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Portfolio</title>
    <link rel="stylesheet" href="../public/style.css">
    <link rel="stylesheet" href="../public/admin.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #333 0%, #1a1a1a 100%);
            color: white;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        .admin-header h1 {
            margin: 0 0 0.5rem 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            color: #ff7a00;
            font-size: 2.5rem;
            margin: 0.5rem 0;
        }
        .stat-card p {
            color: #666;
            margin: 0;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .menu-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(255,122,0,0.2);
        }
        .menu-card a {
            margin-top: auto;
        }
        .logout-btn {
            background: #dc3545 !important;
        }
        .logout-btn:hover {
            background: #c82333 !important;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="admin-container" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1>📊 Dashboard Admin</h1>
                <p>Gérez votre portfolio depuis cet espace</p>
            </div>
            <a href="../public/index.php" class="btn btn-primary" onmouseover="this.style.background='#ff9933'" onmouseout="this.style.background='#ff7a00'">🌐 Voir le Portfolio Public</a>
        </div>
    </div>

    <div class="admin-container">
        <h2 style="margin-top: 2rem;">Statistiques</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <p>Projets</p>
                <h3><?= $projects_count ?></h3>
            </div>
            <div class="stat-card">
                <p>Compétences</p>
                <h3><?= $skills_count ?></h3>
            </div>
            <div class="stat-card">
                <p>Services</p>
                <h3><?= $services_count ?></h3>
            </div>
            <div class="stat-card">
                <p>Messages reçus</p>
                <h3><?= $messages_count ?></h3>
            </div>
        </div>

        <h2>Gestion du contenu</h2>
        <div class="menu-grid">
            <div class="menu-card">
                <h3>📁 Projets</h3>
                <p>Créez et gérez vos projets</p>
                <a href="projects.php" class="btn btn-primary">Gérer les projets</a>
            </div>

            <div class="menu-card">
                <h3>⚡ Compétences</h3>
                <p>Mettez à jour vos compétences</p>
                <a href="skills.php" class="btn btn-primary">Gérer les compétences</a>
            </div>

            <div class="menu-card">
                <h3>💼 Services</h3>
                <p>Définissez vos services</p>
                <a href="services.php" class="btn btn-primary">Gérer les services</a>
            </div>

            <div class="menu-card">
                <h3>💬 Messages</h3>
                <p>Consultez les messages reçus</p>
                <a href="messages.php" class="btn btn-primary">Voir les messages</a>
            </div>

            <div class="menu-card">
                <h3>👤 Profil</h3>
                <p>Modifiez vos informations</p>
                <a href="profil-edit.php" class="btn btn-primary">Éditer le profil</a>
            </div>

            <div class="menu-card">
                <h3>🚪 Déconnexion</h3>
                <p>Quittez votre session</p>
                <a href="logout.php" class="btn btn-secondary logout-btn">Se déconnecter</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Mon Portfolio. Tous droits réservés.</p>
    </footer>
</body>
</html>