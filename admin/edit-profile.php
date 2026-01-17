<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/upload-handler.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';
$activeTab = $_GET['tab'] ?? 'public';

// Récupérer les infos de l'admin
$user = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
$user->execute([$user_id]);
$user_data = $user->fetch();

// Récupérer le profil public
$profil = $pdo->query("SELECT * FROM profil LIMIT 1")->fetch();
if (!$profil) {
    $pdo->query("INSERT INTO profil (titre, sous_titre, bio) VALUES ('Mon Portfolio', 'Développeur', '')");
    $profil = $pdo->query("SELECT * FROM profil LIMIT 1")->fetch();
}

// Traiter la mise à jour du profil admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $activeTab === 'admin') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $photo = $user_data['photo'] ?? '';

    // Traiter l'upload de photo
    if (isset($_FILES['photo_file']) && $_FILES['photo_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = uploadPhoto($_FILES['photo_file']);
        if ($upload_result['success']) {
            if (!empty($user_data['photo']) && strpos($user_data['photo'], 'uploads/') !== false) {
                deletePhoto($user_data['photo']);
            }
            $photo = $upload_result['path'];
        } else {
            $error = $upload_result['message'];
        }
    }

    if (empty($nom)) {
        $error = 'Le nom est requis';
    } elseif (empty($email)) {
        $error = 'L\'email est requis';
    } elseif (!$error) {
        try {
            $update = $pdo->prepare("UPDATE admin SET nom = ?, email = ?, bio = ?, photo = ? WHERE id = ?");
            $update->execute([$nom, $email, $bio, $photo, $user_id]);
            
            $message = '✓ Profil admin mis à jour avec succès!';
            
            $user = $pdo->prepare("SELECT * FROM admin WHERE id = ?");
            $user->execute([$user_id]);
            $user_data = $user->fetch();
        } catch (Exception $e) {
            $error = 'Erreur: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// Traiter la mise à jour du profil public
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $activeTab === 'public') {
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
            
            $message = '✓ Profil public mis à jour avec succès!';
            
            $profil = $pdo->query("SELECT * FROM profil LIMIT 1")->fetch();
        } catch (Exception $e) {
            $error = 'Erreur: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// Récupérer les statistiques
$projects_count = $pdo->query("SELECT COUNT(*) as count FROM projects")->fetch()['count'];
$skills_count = $pdo->query("SELECT COUNT(*) as count FROM skills")->fetch()['count'];
$services_count = $pdo->query("SELECT COUNT(*) as count FROM services")->fetch()['count'];
$messages_count = $pdo->query("SELECT COUNT(*) as count FROM messages WHERE lue = 0")->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Profils</title>
    <link rel="stylesheet" href="../public/style.css">
    <link rel="stylesheet" href="../public/admin.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff7a00 0%, #1a1a1a 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            background: rgba(0, 0, 0, 0.3);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        header a {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            font-size: 2rem;
            text-decoration: none;
            cursor: pointer;
        }

        header h1 {
            margin-left: 50px;
            font-size: 2rem;
        }

        .header-buttons {
            display: flex;
            gap: 10px;
        }

        .header-buttons a {
            background: #ff7a00;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.3s;
        }

        .header-buttons a:hover {
            background: #e66b00;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: white;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .tabs a {
            padding: 12px 24px;
            background: #f0f0f0;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .tabs a.active {
            background: linear-gradient(135deg, #ff7a00 0%, #1a1a1a 100%);
            color: white;
        }

        .tabs a:hover {
            background: #e0e0e0;
        }

        .tabs a.active:hover {
            background: linear-gradient(135deg, #ff7a00 0%, #1a1a1a 100%);
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 30px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .form-container h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 3px solid #ff7a00;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff7a00;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #ff7a00;
        }

        .form-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.1rem;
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
        }

        .message.show {
            display: block;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .stats-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stats-card h3 {
            color: #ff7a00;
            font-size: 2rem;
            margin-bottom: 5px;
        }

        .stats-card p {
            color: #888;
            font-size: 0.9rem;
        }

        .profile-preview {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .profile-preview h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .profile-preview p {
            color: #888;
            font-size: 0.9rem;
        }

        .photo-placeholder {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #ff7a00 0%, #1a1a1a 100%);
            border-radius: 50%;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .photo-preview {
            max-width: 150px;
            height: auto;
            border-radius: 8px;
            margin: 10px 0;
        }

        @media (max-width: 768px) {
            .content {
                grid-template-columns: 1fr;
            }

            header {
                flex-direction: column;
                gap: 15px;
            }

            header h1 {
                margin-left: 0;
            }

            .form-buttons {
                flex-direction: column;
            }

            .tabs {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <a href="dashboard.php">←</a>
            <h1>👤 Gérer mes Profils</h1>
            <div class="header-buttons">
                <a href="dashboard.php">Tableau de bord</a>
                <a href="profil.php">👁️ Voir le profil public</a>
            </div>
        </header>

        <div class="tabs">
            <a href="?tab=public" class="<?= $activeTab === 'public' ? 'active' : '' ?>">🌐 Profil Public</a>
            <a href="?tab=admin" class="<?= $activeTab === 'admin' ? 'active' : '' ?>">⚙️ Infos Admin</a>
        </div>

        <div class="content">
            <div class="form-container">
                <?php if ($message): ?>
                    <div class="message success show"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="message error show"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($activeTab === 'public'): ?>
                    <h2>🌐 Profil Public</h2>
                    <p style="color: #666; margin-bottom: 20px;">Informations visibles sur votre page publique</p>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-section">
                            <h3>Informations Principales</h3>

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
                                <textarea id="bio" name="bio" placeholder="Présentez-vous..."><?= htmlspecialchars($profil['bio'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>📸 Photos</h3>

                            <div class="form-group">
                                <label for="photo_couverture">Photo de couverture</label>
                                <?php if (!empty($profil['photo_couverture'])): ?>
                                    <div style="margin-bottom: 1rem;">
                                        <?php 
                                            $cover_src = $profil['photo_couverture'];
                                            if (strpos($cover_src, 'http') === false) {
                                                $cover_src = '../' . $cover_src;
                                            }
                                        ?>
                                        <img src="<?= htmlspecialchars($cover_src) ?>" alt="Couverture" style="max-width: 100%; height: auto; border-radius: 5px;">
                                        <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">Couverture actuelle</p>
                                    </div>
                                <?php endif; ?>
                                <input type="file" id="photo_couverture" name="photo_couverture" accept="image/*" style="padding: 0.8rem; border: 2px dashed #ccc; border-radius: 4px; width: 100%;">
                                <small style="color: #666; display: block; margin-top: 0.5rem;">Recommandé: 1200x300px</small>
                            </div>

                            <div class="form-group">
                                <label for="photo_profil">Photo de profil</label>
                                <?php if (!empty($profil['photo_profil'])): ?>
                                    <div style="margin-bottom: 1rem;">
                                        <?php 
                                            $profile_src = $profil['photo_profil'];
                                            if (strpos($profile_src, 'http') === false) {
                                                $profile_src = '../' . $profile_src;
                                            }
                                        ?>
                                        <img src="<?= htmlspecialchars($profile_src) ?>" alt="Profil" class="photo-preview" style="border-radius: 50%; width: 100px; height: 100px; object-fit: cover;">
                                        <p style="color: #666; font-size: 0.9rem;">Photo actuelle</p>
                                    </div>
                                <?php endif; ?>
                                <input type="file" id="photo_profil" name="photo_profil" accept="image/*" style="padding: 0.8rem; border: 2px dashed #ccc; border-radius: 4px; width: 100%;">
                                <small style="color: #666; display: block; margin-top: 0.5rem;">Recommandé: carré (500x500px)</small>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>📞 Coordonnées</h3>

                            <div class="form-group">
                                <label for="email_profil">Email</label>
                                <input type="email" id="email_profil" name="email_profil" value="<?= htmlspecialchars($profil['email'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label for="telephone">Téléphone</label>
                                <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($profil['telephone'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label for="localisation">Localisation</label>
                                <input type="text" id="localisation" name="localisation" value="<?= htmlspecialchars($profil['localisation'] ?? '') ?>" placeholder="ex: Paris, France">
                            </div>

                            <div class="form-group">
                                <label for="lien_cv">Lien vers CV (optionnel)</label>
                                <input type="url" id="lien_cv" name="lien_cv" value="<?= htmlspecialchars($profil['lien_cv'] ?? '') ?>" placeholder="https://...">
                            </div>
                        </div>

                        <div class="form-buttons">
                            <button type="submit" class="btn btn-primary">💾 Enregistrer le profil public</button>
                        </div>
                    </form>

                <?php else: ?>
                    <h2>⚙️ Informations Admin</h2>
                    <p style="color: #666; margin-bottom: 20px;">Vos informations personnelles d'administration</p>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="nom">Nom complet</label>
                            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($user_data['nom'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($user_data['email'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="bio">Biographie</label>
                            <textarea id="bio" name="bio" placeholder="À propos de vous..."><?= htmlspecialchars($user_data['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="photo_file">📸 Photo de profil admin</label>
                            <?php if (!empty($user_data['photo'])): ?>
                                <div style="margin-bottom: 1rem;">
                                    <?php 
                                        $admin_photo_src = $user_data['photo'];
                                        if (strpos($admin_photo_src, 'http') === false) {
                                            $admin_photo_src = '../' . $admin_photo_src;
                                        }
                                    ?>
                                    <img src="<?= htmlspecialchars($admin_photo_src) ?>" alt="Photo admin" class="photo-preview" style="border-radius: 50%; width: 100px; height: 100px; object-fit: cover;">
                                    <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">Photo actuelle</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" id="photo_file" name="photo_file" accept="image/*" style="padding: 0.8rem; border: 2px dashed #ccc; border-radius: 4px; width: 100%;">
                            <small style="color: #666; display: block; margin-top: 0.5rem;">Formats acceptés: JPG, PNG, GIF, WebP (max 5 MB)</small>
                        </div>

                        <div class="form-buttons">
                            <button type="submit" class="btn btn-primary">💾 Enregistrer les modifications</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>

            <div class="sidebar">
                <div class="stats-card">
                    <h3><?= $projects_count ?></h3>
                    <p>Projets</p>
                </div>

                <div class="stats-card">
                    <h3><?= $skills_count ?></h3>
                    <p>Compétences</p>
                </div>

                <div class="stats-card">
                    <h3><?= $services_count ?></h3>
                    <p>Services</p>
                </div>

                <div class="stats-card">
                    <h3><?= $messages_count ?></h3>
                    <p>Messages non lus</p>
                </div>

                <div class="profile-preview">
                    <h3>Vue rapide</h3>
                    <div class="photo-placeholder">👤</div>
                    <h4><?= htmlspecialchars($user_data['nom'] ?? 'Admin') ?></h4>
                    <p><?= htmlspecialchars(substr($user_data['bio'] ?? 'Bio...', 0, 60)) ?></p>
                    <hr style="margin: 15px 0; border: none; border-top: 1px solid #eee;">
                    <p style="font-size: 0.8rem; font-weight: 600;">Profil Public</p>
                    <h4 style="font-size: 1.2rem; margin: 5px 0;"><?= htmlspecialchars($profil['titre'] ?? 'Titre') ?></h4>
                    <p style="font-size: 0.85rem;"><?= htmlspecialchars($profil['sous_titre'] ?? '') ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
