<?php
require_once __DIR__ . '/includes/db.php';

echo "<h1>Migration - Création de la table Profil</h1>";

try {
    // Créer la table profil
    $pdo->query("CREATE TABLE IF NOT EXISTS profil (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(200),
        sous_titre VARCHAR(200),
        bio TEXT,
        photo_profil VARCHAR(500),
        photo_couverture VARCHAR(500),
        localisation VARCHAR(100),
        telephone VARCHAR(20),
        email VARCHAR(100),
        lien_cv VARCHAR(500),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    echo "<p style='color: green;'>✓ Table 'profil' créée avec succès!</p>";
    
    // Vérifier si des données existent déjà
    $count = $pdo->query("SELECT COUNT(*) as count FROM profil")->fetch()['count'];
    
    if ($count === 0) {
        // Insérer un enregistrement par défaut
        $pdo->query("INSERT INTO profil (titre, sous_titre, bio) VALUES (
            'Développeur Full Stack',
            'Créateur de solutions web innovantes',
            'Bienvenue sur mon portfolio! Je suis un développeur passionné par la création de solutions web modernes et efficaces.'
        )");
        echo "<p style='color: green;'>✓ Profil par défaut créé!</p>";
    } else {
        echo "<p style='color: blue;'>ℹ️ Profil existant conservé</p>";
    }
    
    echo "<h2 style='color: green;'>✓ Migration réussie!</h2>";
    echo "<p><a href='admin/edit-profile.php'>Éditer le profil</a></p>";
    echo "<p><a href='public/index.php'>Voir le portfolio</a></p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>✗ Erreur: " . htmlspecialchars($e->getMessage()) . "</h2>";
}
?>
