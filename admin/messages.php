<?php
require_once 'auth.php';

// Suppression d'un message
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
    header('Location: messages.php');
    exit;
}

// Récupération des messages
$messages = $pdo->query("SELECT * FROM messages ORDER BY date_creation DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages reçus</title>
    <link rel="stylesheet" href="../public/style.css">
    <link rel="stylesheet" href="../public/admin.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .messages-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .message-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #ff7a00;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        .message-header h4 {
            margin: 0;
            color: #333;
        }
        .message-meta {
            color: #666;
            font-size: 0.9rem;
        }
        .message-meta span {
            margin-right: 1rem;
        }
        .message-content {
            background: #f9f9f9;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
            line-height: 1.6;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            font-size: 0.85rem;
        }
        .delete-btn:hover {
            background: #c82333;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #ff7a00;
            text-decoration: none;
            font-weight: bold;
        }
        .no-messages {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
            <a href="dashboard.php" class="back-link">← Retour au dashboard</a>
            <a href="../public/index.php" class="link-inline-primary">🌐 Voir le Portfolio Public</a>
        </div>
        
        <h2>Messages reçus (<?= count($messages) ?>)</h2>

        <?php if (count($messages) === 0): ?>
            <div class="no-messages">
                <p>Aucun message reçu pour le moment</p>
            </div>
        <?php else: ?>
            <div class="messages-list">
                <?php foreach ($messages as $m): ?>
                    <div class="message-card">
                        <div class="message-header">
                            <div>
                                <h4><?= htmlspecialchars($m['nom']) ?></h4>
                                <div class="message-meta">
                                    <span>📧 <?= htmlspecialchars($m['email']) ?></span>
                                    <?php if (!empty($m['telephone'])): ?>
                                        <span>📱 <?= htmlspecialchars($m['telephone']) ?></span>
                                    <?php endif; ?>
                                    <span>📅 <?= htmlspecialchars($m['date_creation']) ?></span>
                                </div>
                            </div>
                            <a href="messages.php?delete=<?= $m['id'] ?>" class="btn btn-secondary" onclick="return confirm('Êtes-vous sûr?')">🗑️ Supprimer</a>
                        </div>
                        
                        <div style="margin-bottom: 0.5rem;">
                            <strong>Sujet:</strong> <?= htmlspecialchars($m['sujet']) ?>
                        </div>
                        
                        <div class="message-content">
                            <?= nl2br(htmlspecialchars($m['message'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>