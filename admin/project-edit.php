<?php
require_once 'auth.php';
require_once 'config/database.php';

$id = intval($_GET['id'] ?? 0);

if(empty($id)) {
    $_SESSION['error'] = "ID du projet invalide.";
    header('Location: projects.php');
    exit();
}

// Récupérer le projet
try {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch();
    
    if(!$project) {
        $_SESSION['error'] = "Projet non trouvé.";
        header('Location: projects.php');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur lors de la récupération du projet.";
    header('Location: projects.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Modifier le Projet</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/projects.css">
    <link rel="stylesheet" href="../public/admin.css">
    <style>
        .heading-primary { color: #ff7a00; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="container-full">
        <header>
            <h1>✏️ Modifier le Projet</h1>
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
                <h2 class="heading-primary">Modifier le projet: <?= htmlspecialchars($project['title']); ?></h2>
                
                <form action="project-edit-process.php" method="POST" enctype="multipart/form-data" id="projectForm">
                    <input type="hidden" name="id" value="<?= $project['id']; ?>">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="title">Titre du projet * :</label>
                            <input type="text" id="title" name="title" value="<?= htmlspecialchars($project['title']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Catégorie * :</label>
                            <select id="category" name="category" required>
                                <option value="Web" <?= $project['category'] === 'Web' ? 'selected' : ''; ?>>Développement Web</option>
                                <option value="Backend" <?= $project['category'] === 'Backend' ? 'selected' : ''; ?>>Backend & API</option>
                                <option value="Frontend" <?= $project['category'] === 'Frontend' ? 'selected' : ''; ?>>Frontend</option>
                                <option value="Mobile" <?= $project['category'] === 'Mobile' ? 'selected' : ''; ?>>Application Mobile</option>
                                <option value="Data" <?= $project['category'] === 'Data' ? 'selected' : ''; ?>>Data Science</option>
                                <option value="ML" <?= $project['category'] === 'ML' ? 'selected' : ''; ?>>Machine Learning</option>
                                <option value="Autre" <?= $project['category'] === 'Autre' ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description * :</label>
                        <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($project['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="technologies">Technologies utilisées * :</label>
                        <input type="text" id="technologies" name="technologies" value="<?= htmlspecialchars($project['technologies']); ?>" required>
                        <small>Séparez les technologies par des virgules</small>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="github_url">URL GitHub :</label>
                            <input type="url" id="github_url" name="github_url" value="<?= htmlspecialchars($project['github_url'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="demo_url">URL Demo :</label>
                            <input type="url" id="demo_url" name="demo_url" value="<?= htmlspecialchars($project['demo_url'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Chemin de l'image :</label>
                        <input type="text" id="image" name="image" value="<?= htmlspecialchars($project['image'] ?? ''); ?>">
                        <small>Entrez le chemin relatif de l'image</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
                        <a href="projects.php" class="btn btn-secondary">❌ Annuler</a>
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
