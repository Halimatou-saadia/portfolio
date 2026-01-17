<?php
require_once 'auth.php';

// Suppression d'une compétence
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM skills WHERE id = ?")->execute([$id]);
    header('Location: skills.php');
    exit;
}

// Ajout/Modification d'une compétence
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$skill = null;
$success = '';
$error = '';

if ($edit_id) {
    $skill = $pdo->query("SELECT * FROM skills WHERE id = $edit_id")->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $niveau = (int)($_POST['niveau'] ?? 0);

    if (empty($nom) || $niveau < 0 || $niveau > 100) {
        $error = 'Le nom est requis et le niveau doit être entre 0 et 100.';
    } else {
        try {
            if ($edit_id) {
                $pdo->prepare("
                    UPDATE skills 
                    SET nom = ?, niveau = ?
                    WHERE id = ?
                ")->execute([$nom, $niveau, $edit_id]);
                $success = 'Compétence modifiée avec succès!';
            } else {
                $pdo->prepare("
                    INSERT INTO skills (nom, niveau)
                    VALUES (?, ?)
                ")->execute([$nom, $niveau]);
                $success = 'Compétence ajoutée avec succès!';
            }
            $edit_id = null;
            $skill = null;
        } catch (PDOException $e) {
            $error = 'Erreur: ' . $e->getMessage();
        }
    }
}

$skills = $pdo->query("SELECT * FROM skills ORDER BY niveau DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les compétences</title>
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
        .skills-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        .skill-item {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .skill-item h4 {
            margin-top: 0;
            color: #333;
        }
        .skill-level {
            background: #ddd;
            height: 20px;
            border-radius: 4px;
            overflow: hidden;
            margin: 1rem 0;
        }
        .skill-level-fill {
            background: #ff7a00;
            height: 100%;
            transition: width 0.3s ease;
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
            <h3><?= $edit_id ? 'Modifier la compétence' : 'Ajouter une nouvelle compétence' ?></h3>
            
            <?php if ($error): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nom de la compétence:</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($skill['nom'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Niveau (0-100):</label>
                    <input type="number" name="niveau" min="0" max="100" value="<?= $skill['niveau'] ?? 50 ?>" required>
                </div>

                <button type="submit" class="submit-btn"><?= $edit_id ? 'Modifier' : 'Ajouter' ?></button>
                <?php if ($edit_id): ?>
                    <a href="skills.php" class="btn btn-secondary ml-small">Annuler</a>
                <?php endif; ?>
            </form>
        </div>

        <h2>Mes compétences (<?= count($skills) ?>)</h2>
        <div class="skills-list">
            <?php foreach ($skills as $s): ?>
                <div class="skill-item">
                    <h4><?= htmlspecialchars($s['nom']) ?></h4>
                    <div class="skill-level">
                        <div class="skill-level-fill" style="width: <?= $s['niveau'] ?>%"></div>
                    </div>
                    <p style="text-align: center; margin: 0;"><?= $s['niveau'] ?>%</p>
                    <div class="actions">
                        <a href="skills.php?edit=<?= $s['id'] ?>" class="btn btn-primary">✏️ Modifier</a>
                        <a href="skills.php?delete=<?= $s['id'] ?>" class="btn btn-secondary" onclick="return confirm('Êtes-vous sûr?')">🗑️ Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>