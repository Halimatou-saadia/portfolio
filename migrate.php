<?php
require_once __DIR__ . '/includes/db.php';

echo "<h1>Mise à jour de la Base de Données</h1>";

// Vérifier et ajouter les colonnes manquantes à la table admin
$columns_to_add = [
    'nom' => "VARCHAR(100)",
    'email' => "VARCHAR(100)",
    'bio' => "TEXT",
    'photo' => "VARCHAR(500)"
];

echo "<h2>Vérification de la table 'admin':</h2>";

try {
    // Récupérer la structure actuelle de la table
    $columns = $pdo->query("DESC admin")->fetchAll(PDO::FETCH_ASSOC);
    $existing_columns = [];
    
    foreach ($columns as $col) {
        $existing_columns[] = $col['Field'];
    }
    
    echo "<p>Colonnes existantes: " . implode(", ", $existing_columns) . "</p>";
    
    // Ajouter les colonnes manquantes
    foreach ($columns_to_add as $col_name => $col_type) {
        if (!in_array($col_name, $existing_columns)) {
            echo "<p>➕ Ajout de la colonne: <strong>$col_name</strong>...</p>";
            $pdo->query("ALTER TABLE admin ADD COLUMN $col_name $col_type");
            echo "<p style='color: green;'>✓ Colonne $col_name ajoutée avec succès!</p>";
        } else {
            echo "<p>✓ Colonne $col_name existe déjà</p>";
        }
    }
    
    echo "<h2 style='color: green;'>✓ Base de données mise à jour avec succès!</h2>";
    echo "<p><a href='admin/dashboard.php'>← Retour au tableau de bord admin</a></p>";
    echo "<p><a href='admin/edit-profile.php'>Éditer le profil</a></p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>✗ Erreur: " . htmlspecialchars($e->getMessage()) . "</h2>";
    echo "<p><a href='javascript:history.back()'>← Retour</a></p>";
}
?>
