<?php
require_once __DIR__ . '/../includes/db.php';

// Récupération des données
try {
    $profil   = $pdo->query("SELECT * FROM profil LIMIT 1")->fetch();
    $skills   = $pdo->query("SELECT id, nom, niveau FROM skills ORDER BY niveau DESC")->fetchAll();
    $projects = $pdo->query("SELECT id, titre, description, lien, image FROM projects ORDER BY id DESC")->fetchAll();
    $services = $pdo->query("SELECT id, nom, description, icone FROM services")->fetchAll();
} catch (PDOException $e) {
    $profil = $skills = $projects = $services = [];
}

// Données par défaut si vide
if (!$profil) {
    $profil = [
        'titre' => 'Bienvenue dans mon Portfolio',
        'sous_titre' => 'Développeur passionné par la création de solutions web innovantes',
        'bio' => '',
        'photo_profil' => '',
        'photo_couverture' => ''
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio - Développeur Full Stack</title>
    <meta name="description" content="Portfolio professionnel présentant mes compétences en développement web et mes projets">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header et Navigation -->
    <header>
        <nav>
            <div class="logo">Portfolio</div>
            <ul>
                <li><a href="#hero">Accueil</a></li>
                <li><a href="#skills">Compétences</a></li>
                <li><a href="#projects">Projets</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="../admin/login.php">Admin</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section avec Profil -->
    <section id="hero" class="bg-gradient-primary">
        <?php if (!empty($profil['photo_couverture'])): ?>
            <?php 
                $cover_src = $profil['photo_couverture'];
                if (strpos($cover_src, 'http') === false) {
                    $cover_src = '../' . $cover_src;
                }
            ?>
            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('<?= htmlspecialchars($cover_src) ?>'); background-size: cover; background-position: center; opacity: 0.3; z-index: 0;"></div>
        <?php endif; ?>
        
        <div class="hero-content" style="position: relative; z-index: 1; max-width: 800px; margin: 0 auto;">
            <?php if (!empty($profil['photo_profil'])): ?>
                <?php 
                    $photo_src = $profil['photo_profil'];
                    if (strpos($photo_src, 'http') === false) {
                        $photo_src = '../' . $photo_src;
                    }
                ?>
                <img src="<?= htmlspecialchars($photo_src) ?>" alt="Photo" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 5px solid white; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
            <?php endif; ?>
            
            <h1 style="color: white; font-size: 3rem; margin-bottom: 10px;"><?= htmlspecialchars($profil['titre'] ?? 'Mon Portfolio') ?></h1>
            <p style="color: rgba(255,255,255,0.9); font-size: 1.3rem; margin-bottom: 30px;"><?= htmlspecialchars($profil['sous_titre'] ?? '') ?></p>
            
            <?php if (!empty($profil['bio'])): ?>
                <p style="color: rgba(255,255,255,0.85); font-size: 1.1rem; line-height: 1.6; margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
                    <?= nl2br(htmlspecialchars($profil['bio'])) ?>
                </p>
            <?php endif; ?>
            
            <a href="#projects" class="cta-button">Découvrir mes projets</a>
        </div>
    </section>

    <!-- Compétences -->
    <section id="skills">
        <h2>Mes Compétences</h2>
        <div class="skills-container">
            <?php if (count($skills) > 0): ?>
                <?php foreach ($skills as $skill): ?>
                    <div class="skill-item">
                        <strong><?= htmlspecialchars($skill['nom']) ?></strong>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?= (int)$skill['niveau'] ?>%"></div>
                        </div>
                        <small><?= (int)$skill['niveau'] ?>%</small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center;">Aucune compétence enregistrée</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Projets -->
    <section id="projects">
        <h2>Mes Projets</h2>
        <div class="projects-container">
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="project-card fade-in">
                        <div class="project-image">
                            <?php if (!empty($project['image'])): ?>
                                <?php 
                                    // Gérer les deux formats: URLs externes et images uploadées
                                    $image_src = $project['image'];
                                    if (strpos($image_src, 'http') === false) {
                                        $image_src = '../' . $image_src;
                                    }
                                ?>
                                <img src="<?= htmlspecialchars($image_src) ?>" alt="<?= htmlspecialchars($project['titre']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                📱 <?= htmlspecialchars($project['titre']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="project-info">
                            <h3><?= htmlspecialchars($project['titre']) ?></h3>
                            <p><?= htmlspecialchars($project['description']) ?></p>
                            <?php if (!empty($project['lien'])): ?>
                                <a href="<?= htmlspecialchars($project['lien']) ?>" class="project-link" target="_blank">Voir le projet →</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center;">Aucun projet enregistré</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Services -->
    <section id="services">
        <h2>Mes Services</h2>
        <div class="services-container">
            <?php if (count($services) > 0): ?>
                <?php foreach ($services as $service): ?>
                    <div class="service-card">
                        <div class="service-icon"><?= htmlspecialchars($service['icone']) ?></div>
                        <h3><?= htmlspecialchars($service['nom']) ?></h3>
                        <p><?= htmlspecialchars($service['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center;">Aucun service enregistré</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact">
        <h2>Me Contacter</h2>
        <div class="contact-container">
            <form method="POST" action="contact.php">
                <div class="form-group">
                    <label for="name">Nom:</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Téléphone (optionnel):</label>
                    <input type="tel" id="phone" name="phone">
                </div>

                <div class="form-group">
                    <label for="subject">Sujet:</label>
                    <input type="text" id="subject" name="subject" required>
                </div>

                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" required></textarea>
                </div>

                <button type="submit" class="submit-btn">Envoyer le message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Mon Portfolio. Tous droits réservés.</p>
        <div class="social-links">
            <a href="https://linkedin.com" target="_blank">LinkedIn</a>
            <a href="https://github.com" target="_blank">GitHub</a>
            <a href="https://twitter.com" target="_blank">Twitter</a>
        </div>
    </footer>

    <script>
        // Animation au défilement
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.project-card, .skill-item, .service-card').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
