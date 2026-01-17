<?php
require_once 'auth.php';
require_once __DIR__ . '/../includes/upload-handler.php';

// Suppression d'un projet
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $project = $pdo->query("SELECT * FROM projects WHERE id = $id")->fetch();
    if ($project && $project['image']) {
        deletePhoto($project['image']);
    }
    $pdo->prepare("DELETE FROM projects WHERE id = ?")->execute([$id]);
    header('Location: projects.php');
    exit;
}

// Ajout/Modification d'un projet
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$project = null;
$success = '';
$error = '';

if ($edit_id) {
    $project = $pdo->query("SELECT * FROM projects WHERE id = $edit_id")->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $lien = trim($_POST['lien'] ?? '');
    $image = $project['image'] ?? '';

    // Traiter l'upload de photo
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = uploadPhoto($_FILES['photo']);
        if ($upload_result['success']) {
            // Si on modifie et qu'il y avait déjà une image, la supprimer
            if ($edit_id && !empty($project['image'])) {
                deletePhoto($project['image']);
            }
            $image = $upload_result['path'];
        } else {
            $error = $upload_result['message'];
        }
    }

    if (empty($titre) || empty($description)) {
        $error = 'Le titre et la description sont obligatoires.';
    } elseif (!$error) {
        try {
            if ($edit_id) {
                $pdo->prepare("
                    UPDATE projects 
                    SET titre = ?, description = ?, lien = ?, image = ?
                    WHERE id = ?
                ")->execute([$titre, $description, $lien, $image, $edit_id]);
                $success = 'Projet modifié avec succès!';
            } else {
                $pdo->prepare("
                    INSERT INTO projects (titre, description, lien, image)
                    VALUES (?, ?, ?, ?)
                ")->execute([$titre, $description, $lien, $image]);
                $success = 'Projet ajouté avec succès!';
            }
            $edit_id = null;
            $project = null;
        } catch (PDOException $e) {
            $error = 'Erreur: ' . $e->getMessage();
        }
    }
}

$projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les projets</title>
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
        .projects-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        .project-item {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }
        .project-item h4 {
            margin-top: 0;
            color: #333;
        }
        .actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .actions a, .actions button {
            flex: 1;
            padding: 0.5rem;
            border: none;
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
            <h3><?= $edit_id ? 'Modifier le projet' : 'Ajouter un nouveau projet' ?></h3>
            
            <?php if ($error): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Titre:</label>
                    <input type="text" name="titre" value="<?= htmlspecialchars($project['titre'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" required><?= htmlspecialchars($project['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Lien (optionnel):</label>
                    <input type="url" name="lien" value="<?= htmlspecialchars($project['lien'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>📸 Photo du projet:</label>
                    <?php if ($project && !empty($project['image'])): ?>
                        <div style="margin-bottom: 1rem;">
                            <img src="../<?= htmlspecialchars($project['image']) ?>" alt="Photo" style="max-width: 200px; border-radius: 4px;">
                            <p style="color: #666; font-size: 0.9rem;">Photo actuelle</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="photo" accept="image/*" style="padding: 0.8rem; border: 2px dashed #ccc; border-radius: 4px; width: 100%;">
                    <small style="color: #666;">Formats acceptés: JPG, PNG, GIF, WebP (max 5 MB)</small>
                </div>

                <button type="submit" class="submit-btn"><?= $edit_id ? 'Modifier' : 'Ajouter' ?></button>
                <?php if ($edit_id): ?>
                    <a href="projects.php" class="btn btn-secondary ml-small">Annuler</a>
                <?php endif; ?>
            </form>
        </div>

        <h2>Mes projets (<?= count($projects) ?>)</h2>
        <div class="projects-list">
            <?php foreach ($projects as $p): ?>
                <div class="project-item">
                    <h4><?= htmlspecialchars($p['titre']) ?></h4>
                    <p><?= htmlspecialchars(substr($p['description'], 0, 100)) ?>...</p>
                    <small>Lien: <?= htmlspecialchars($p['lien'] ?? 'N/A') ?></small>
                    <div class="actions" style="margin-top:auto;">
                        <a href="projects.php?edit=<?= $p['id'] ?>" class="btn btn-primary">✏️ Modifier</a>
                        <a href="projects.php?delete=<?= $p['id'] ?>" class="btn btn-secondary" onclick="return confirm('Êtes-vous sûr?')">🗑️ Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>