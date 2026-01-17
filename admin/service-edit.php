<?php
require_once 'auth.php';
require_once 'config/database.php';

$id = intval($_GET['id'] ?? 0);

if(empty($id)) {
    $_SESSION['error'] = "ID du service invalide.";
    header('Location: services.php');
    exit();
}

// Récupérer le service
try {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();
    
    if(!$service) {
        $_SESSION['error'] = "Service non trouvé.";
        header('Location: services.php');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur lors de la récupération du service.";
    header('Location: services.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Modifier le Service</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="../public/admin.css">
    <style>
        .heading-primary { color: #ff7a00; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="container-full">
        <header>
            <h1>✏️ Modifier le Service</h1>
        </header>
        
        <nav class="main-nav">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="projects.php">📁 Projets</a>
            <a href="services.php">🎯 Services</a>
            <a href="skills.php">⭐ Compétences</a>
            <a href="logout.php">🚪 Déconnexion</a>
        </nav>
        
        <main class="main-content">
            <div class="form-container">
                <h2 class="heading-primary">Modifier: <?= htmlspecialchars($service['title']); ?></h2>
                
                <form action="service-edit-process.php" method="POST">
                    <input type="hidden" name="id" value="<?= $service['id']; ?>">
                    
                    <div class="form-group">
                        <label for="title">Titre * :</label>
                        <input type="text" id="title" name="title" value="<?= htmlspecialchars($service['title']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description * :</label>
                        <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($service['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="icon">Icône (Emoji) :</label>
                        <input type="text" id="icon" name="icon" value="<?= htmlspecialchars($service['icon'] ?? ''); ?>" placeholder="Ex: 🎯">
                        <small>Entrez un emoji pour l'icône</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
                        <a href="services.php" class="btn btn-secondary">❌ Annuler</a>
                    </div>
                </form>
            </div>
        </main>
        
        <footer>
            <p>&copy; 2026 Portfolio Admin - Tous droits réservés</p>
        </footer>
    </div>
</body>
</html>
