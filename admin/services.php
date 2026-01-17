<?php
require_once 'auth.php';

// Suppression d'un service
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
    header('Location: services.php');
    exit;
}

// Ajout/Modification d'un service
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$service = null;
$success = '';
$error = '';

if ($edit_id) {
    $service = $pdo->query("SELECT * FROM services WHERE id = $edit_id")->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icone = trim($_POST['icone'] ?? '💼');

    if (empty($nom) || empty($description)) {
        $error = 'Le nom et la description sont obligatoires.';
    } else {
        try {
            if ($edit_id) {
                $pdo->prepare("
                    UPDATE services 
                    SET nom = ?, description = ?, icone = ?
                    WHERE id = ?
                ")->execute([$nom, $description, $icone, $edit_id]);
                $success = 'Service modifié avec succès!';
            } else {
                $pdo->prepare("
                    INSERT INTO services (nom, description, icone)
                    VALUES (?, ?, ?)
                ")->execute([$nom, $description, $icone]);
                $success = 'Service ajouté avec succès!';
            }
            $edit_id = null;
            $service = null;
        } catch (PDOException $e) {
            $error = 'Erreur: ' . $e->getMessage();
        }
    }
}

$services = $pdo->query("SELECT * FROM services")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les services</title>
    <link rel="stylesheet" href="../public/style.css">
    <link rel="stylesheet" href="../public/admin.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .form-section {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .form-section h3 {
            margin-top: 0;
        }
        .services-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        .service-item {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .service-item h4 {
            margin-top: 0;
            color: #333;
        }
        .service-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .actions a {
            flex: 1;
            padding: 0.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
        }
        .edit-btn {
            background: #17a2b8;
            color: white;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #ff7a00;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
            <a href="dashboard.php" class="back-link">← Retour au dashboard</a>
            <a href="../public/index.php" class="link-inline-primary">🌐 Voir le Portfolio Public</a>
        </div>
        
        <div class="form-section">
            <h3><?= $edit_id ? 'Modifier le service' : 'Ajouter un nouveau service' ?></h3>
            
            <?php if ($error): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nom du service:</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($service['nom'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" required><?= htmlspecialchars($service['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Icône (emoji ou URL):</label>
                    <input type="text" name="icone" value="<?= htmlspecialchars($service['icone'] ?? '💼') ?>" placeholder="💼">
                </div>

                <button type="submit" class="submit-btn"><?= $edit_id ? 'Modifier' : 'Ajouter' ?></button>
                <?php if ($edit_id): ?>
                    <a href="services.php" class="btn btn-secondary ml-small">Annuler</a>
                <?php endif; ?>
            </form>
        </div>

        <h2>Mes services (<?= count($services) ?>)</h2>
        <div class="services-list">
            <?php foreach ($services as $srv): ?>
                <div class="service-item">
                    <div class="service-icon"><?= htmlspecialchars($srv['icone']) ?></div>
                    <h4><?= htmlspecialchars($srv['nom']) ?></h4>
                    <p><?= htmlspecialchars($srv['description']) ?></p>
                    <div class="actions">
                        <a href="services.php?edit=<?= $srv['id'] ?>" class="btn btn-primary">✏️ Modifier</a>
                        <a href="services.php?delete=<?= $srv['id'] ?>" class="btn btn-secondary" onclick="return confirm('Êtes-vous sûr?')">🗑️ Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>