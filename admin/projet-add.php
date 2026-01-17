<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Ajouter un Projet</title>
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
            <h1>➕ Ajouter un Nouveau Projet</h1>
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
                <h2 class="heading-primary">Formulaire d'ajout de projet</h2>
                
                <form action="projet-add-process.php" method="POST" enctype="multipart/form-data" id="projectForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="title">Titre du projet * :</label>
                            <input type="text" id="title" name="title" required placeholder="Ex: Chatbot Intelligent">
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Catégorie * :</label>
                            <select id="category" name="category" required>
                                <option value="">-- Choisir une catégorie --</option>
                                <option value="Web">Développement Web</option>
                                <option value="Backend">Backend & API</option>
                                <option value="Frontend">Frontend</option>
                                <option value="Mobile">Application Mobile</option>
                                <option value="Data">Data Science</option>
                                <option value="ML">Machine Learning</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description * :</label>
                        <textarea id="description" name="description" rows="5" required placeholder="Décrivez votre projet en quelques phrases..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="technologies">Technologies utilisées * :</label>
                        <input type="text" id="technologies" name="technologies" required placeholder="Ex: PHP,MySQL,JavaScript (séparées par des virgules)">
                        <small>Séparez les technologies par des virgules</small>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="github_url">URL GitHub :</label>
                            <input type="url" id="github_url" name="github_url" placeholder="https://github.com/user/projet">
                        </div>
                        
                        <div class="form-group">
                            <label for="demo_url">URL Demo :</label>
                            <input type="url" id="demo_url" name="demo_url" placeholder="https://demo.example.com">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Chemin de l'image :</label>
                        <input type="text" id="image" name="image" placeholder="images/projet.jpg">
                        <small>Entrez le chemin relatif de l'image (ex: images/portfolio.jpg)</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">💾 Enregistrer le projet</button>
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
