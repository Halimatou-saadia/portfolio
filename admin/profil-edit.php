<?php
session_start();
require_once 'auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/upload-handler.php';

$message = '';
$error = '';

// Récupérer le profil
$profil = $pdo->query("SELECT * FROM profil LIMIT 1")->fetch();
if (!$profil) {
    $pdo->query("INSERT INTO profil (titre, sous_titre, bio) VALUES ('Mon Portfolio', 'Développeur', '')");
    $profil = $pdo->query("SELECT * FROM profil LIMIT 1")->fetch();
}

// Traiter la mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'] ?? '';
    $sous_titre = $_POST['sous_titre'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $localisation = $_POST['localisation'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $email_profil = $_POST['email_profil'] ?? '';
    $lien_cv = $_POST['lien_cv'] ?? '';
    
    $photo_profil = $profil['photo_profil'] ?? '';
    $photo_couverture = $profil['photo_couverture'] ?? '';

    // Traiter l'upload de photo de profil
    if (isset($_FILES['photo_profil']) && $_FILES['photo_profil']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = uploadPhoto($_FILES['photo_profil']);
        if ($upload_result['success']) {
            if (!empty($profil['photo_profil']) && strpos($profil['photo_profil'], 'uploads/') !== false) {
                deletePhoto($profil['photo_profil']);
            }
            $photo_profil = $upload_result['path'];
        } else {
            $error = $upload_result['message'];
        }
    }

    // Traiter l'upload de photo de couverture
    if (isset($_FILES['photo_couverture']) && $_FILES['photo_couverture']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = uploadPhoto($_FILES['photo_couverture']);
        if ($upload_result['success']) {
            if (!empty($profil['photo_couverture']) && strpos($profil['photo_couverture'], 'uploads/') !== false) {
                deletePhoto($profil['photo_couverture']);
            }
            $photo_couverture = $upload_result['path'];
        } else {
            $error = $upload_result['message'];
        }
    }

    if (empty($titre)) {
        $error = 'Le titre est requis';
    } elseif (!$error) {
        try {
            $update = $pdo->prepare("UPDATE profil SET titre = ?, sous_titre = ?, bio = ?, localisation = ?, telephone = ?, email = ?, lien_cv = ?, photo_profil = ?, photo_couverture = ? WHERE id = ?");
            $update->execute([$titre, $sous_titre, $bio, $localisation, $telephone, $email_profil, $lien_cv, $photo_profil, $photo_couverture, $profil['id']]);
            
            $message = '✓ Profil mis à jour avec succès!';
            $profil = $pdo->query("SELECT * FROM profil LIMIT 1")->fetch();
        } catch (Exception $e) {
            $error = 'Erreur: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer le Profil</title>
    <link rel="stylesheet" href="../public/admin.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #1a1a1a;
            color: #fff;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        header {
            background: #222;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 5px solid #ff7a00;
            position: relative;
        }

        header a {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #ff7a00;
            font-size: 2rem;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.3s;
        }

        header a:hover {
            color: #fff;
        }

        header h1 {
            margin-left: 50px;
            font-size: 2rem;
            color: #fff;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .nav-buttons a {
            background: #ff7a00;
            color: #000;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .nav-buttons a:hover {
            background: #fff;
            transform: translateY(-2px);
        }

        .form-container {
            background: #222;
            padding: 30px;
            border-radius: 10px;
            border-left: 5px solid #ff7a00;
            margin-bottom: 30px;
        }

        .form-container h2 {
            color: #ff7a00;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }

        .form-section {
            background: #1a1a1a;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 3px solid #ff7a00;
        }

        .form-section h3 {
            color: #ff7a00;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #333;
            background: #2a2a2a;
            color: #fff;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff7a00;
            background: #333;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .photo-preview-container {
            margin-bottom: 15px;
        }

        .photo-preview {
            max-width: 150px;
            height: auto;
            border-radius: 8px;
            border: 2px solid #ff7a00;
            margin-bottom: 10px;
        }

        .photo-preview.circular {
            border-radius: 50%;
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        .photo-info {
            color: #999;
            font-size: 0.9rem;
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
            border-left: 4px solid;
        }

        .message.show {
            display: block;
        }

        .message.success {
            background: #1a3a1a;
            color: #4ade80;
            border-left-color: #4ade80;
        }

        .message.error {
            background: #3a1a1a;
            color: #ff6b6b;
            border-left-color: #ff6b6b;
        }

        .file-input-label {
            display: block;
            padding: 12px;
            background: #2a2a2a;
            border: 2px dashed #ff7a00;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            color: #ff7a00;
            transition: all 0.3s;
            font-weight: 600;
        }

        .file-input-label:hover {
            background: #333;
        }

        input[type="file"] {
            display: none;
        }

        .small-text {
            color: #999;
            display: block;
            margin-top: 8px;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            header h1 {
                margin-left: 0;
                margin-top: 30px;
            }

            header a {
                position: static;
                display: inline-block;
                margin-bottom: 15px;
            }

            .form-buttons {
                flex-direction: column;
            }

            .nav-buttons {
                flex-direction: column;
            }

            .nav-buttons a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <a href="dashboard.php">←</a>
            <h1>✏️ Éditer le Profil</h1>
            <div class="nav-buttons">
                <a href="dashboard.php">← Tableau de bord</a>
                <a href="profil.php">👁️ Voir le profil</a>
                <a href="../public/index.php">🌐 Portfolio Public</a>
            </div>
        </header>

        <div class="form-container">
            <?php if ($message): ?>
                <div class="message success show">✓ <?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="message error show">✕ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <h2>Mes Informations de Profil</h2>

            <form method="POST" enctype="multipart/form-data">
                <!-- Section Informations principales -->
                <div class="form-section">
                    <h3>📋 Informations Principales</h3>

                    <div class="form-group">
                        <label for="titre">Titre</label>
                        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($profil['titre'] ?? '') ?>" placeholder="ex: Développeur Full Stack" required>
                    </div>

                    <div class="form-group">
                        <label for="sous_titre">Sous-titre</label>
                        <input type="text" id="sous_titre" name="sous_titre" value="<?= htmlspecialchars($profil['sous_titre'] ?? '') ?>" placeholder="ex: Créateur de solutions web">
                    </div>

                    <div class="form-group">
                        <label for="bio">Biographie</label>
                        <textarea id="bio" name="bio" placeholder="Parlez un peu de vous..."><?= htmlspecialchars($profil['bio'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Section Photos -->
                <div class="form-section">
                    <h3>📸 Vos Photos</h3>

                    <div class="form-group">
                        <label for="photo_couverture">Photo de couverture</label>
                        <div class="photo-preview-container">
                            <?php if (!empty($profil['photo_couverture'])): ?>
                                <?php 
                                    $cover_src = $profil['photo_couverture'];
                                    if (strpos($cover_src, 'http') === false) {
                                        $cover_src = '../' . $cover_src;
                                    }
                                ?>
                                <img src="<?= htmlspecialchars($cover_src) ?>" alt="Couverture" class="photo-preview">
                                <div class="photo-info">Photo actuelle</div>
                            <?php endif; ?>
                        </div>
                        <label for="photo_couverture_input" class="file-input-label">
                            📤 Cliquez pour télécharger une photo de couverture
                        </label>
                        <input type="file" id="photo_couverture_input" name="photo_couverture" accept="image/*">
                        <span class="small-text">Recommandé: 1200x300px</span>
                    </div>

                    <div class="form-group">
                        <label for="photo_profil">Photo de profil</label>
                        <div class="photo-preview-container">
                            <?php if (!empty($profil['photo_profil'])): ?>
                                <?php 
                                    $profile_src = $profil['photo_profil'];
                                    if (strpos($profile_src, 'http') === false) {
                                        $profile_src = '../' . $profile_src;
                                    }
                                ?>
                                <img src="<?= htmlspecialchars($profile_src) ?>" alt="Profil" class="photo-preview circular">
                                <div class="photo-info">Photo actuelle</div>
                            <?php endif; ?>
                        </div>
                        <label for="photo_profil_input" class="file-input-label">
                            📤 Cliquez pour télécharger une photo de profil
                        </label>
                        <input type="file" id="photo_profil_input" name="photo_profil" accept="image/*">
                        <span class="small-text">Recommandé: carré (500x500px)</span>
                    </div>
                </div>

                <!-- Section Coordonnées -->
                <div class="form-section">
                    <h3>📞 Coordonnées</h3>

                    <div class="form-group">
                        <label for="email_profil">Email</label>
                        <input type="email" id="email_profil" name="email_profil" value="<?= htmlspecialchars($profil['email'] ?? '') ?>" placeholder="votre@email.com">
                    </div>

                    <div class="form-group">
                        <label for="telephone">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($profil['telephone'] ?? '') ?>" placeholder="+33 6 12 34 56 78">
                    </div>

                    <div class="form-group">
                        <label for="localisation">Localisation</label>
                        <input type="text" id="localisation" name="localisation" value="<?= htmlspecialchars($profil['localisation'] ?? '') ?>" placeholder="ex: Paris, France">
                    </div>

                    <div class="form-group">
                        <label for="lien_cv">Lien vers CV</label>
                        <input type="url" id="lien_cv" name="lien_cv" value="<?= htmlspecialchars($profil['lien_cv'] ?? '') ?>" placeholder="https://...">
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">💾 Enregistrer les modifications</button>
                    <button type="reset" class="btn btn-secondary">Réinitialiser</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('photo_couverture_input').addEventListener('change', function(e) {
            if (this.files.length > 0) {
                document.querySelector('label[for="photo_couverture_input"]').textContent = '✓ ' + this.files[0].name + ' sélectionné';
                document.querySelector('label[for="photo_couverture_input"]').style.borderColor = '#4ade80';
                document.querySelector('label[for="photo_couverture_input"]').style.color = '#4ade80';
            }
        });

        document.getElementById('photo_profil_input').addEventListener('change', function(e) {
            if (this.files.length > 0) {
                document.querySelector('label[for="photo_profil_input"]').textContent = '✓ ' + this.files[0].name + ' sélectionné';
                document.querySelector('label[for="photo_profil_input"]').style.borderColor = '#4ade80';
                document.querySelector('label[for="photo_profil_input"]').style.color = '#4ade80';
            }
        });
    </script>
</body>
</html>
