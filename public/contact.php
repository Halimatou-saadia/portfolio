<?php
require_once __DIR__ . '/../includes/db.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (empty($name)) {
        $error = 'Le nom est requis.';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Un email valide est requis.';
    } elseif (empty($subject)) {
        $error = 'Le sujet est requis.';
    } elseif (empty($message)) {
        $error = 'Le message est requis.';
    } else {
        try {
            // Insertion du message dans la base de données
            $stmt = $pdo->prepare("
                INSERT INTO messages (nom, email, telephone, sujet, message, date_creation)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$name, $email, $phone, $subject, $message]);

            $success = true;
            
            // Envoi d'un email (optionnel - à configurer)
            // mail('votre_email@example.com', 
            //      "Nouveau message: $subject",
            //      "De: $name ($email)\nTéléphone: $phone\n\n$message");
        } catch (PDOException $e) {
            $error = 'Erreur lors de l\'enregistrement du message. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Portfolio</div>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="index.php#contact">Contact</a></li>
                <li><a href="../admin/login.php">Admin</a></li>
            </ul>
        </nav>
    </header>

    <section id="contact">
        <h2>Merci de votre intérêt</h2>
        <div class="contact-container">
            <?php if ($success): ?>
                <div class="success-message">
                    ✓ Votre message a été bien reçu! Je vous recontacterai dans les plus brefs délais.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error-message">
                    ✗ Erreur: <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <p style="text-align: center; margin-bottom: 2rem;">
                Retour à <a href="index.php#contact" style="color: var(--primary-color); text-decoration: none;">la page d'accueil</a>
            </p>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Mon Portfolio. Tous droits réservés.</p>
    </footer>
</body>
</html>