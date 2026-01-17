# 🚀 Guide d'Installation du Portfolio

## Étape 1: Configuration XAMPP

1. Assurez-vous que **Apache** et **MySQL** sont démarrés dans le Panneau de Contrôle XAMPP
2. Ouvrez phpMyAdmin: http://localhost/phpmyadmin

## Étape 2: Créer la Base de Données

### Méthode 1 - Via phpMyAdmin (Recommandée)

1. Dans phpMyAdmin, cliquez sur **Nouvelle base de données**
2. Entrez le nom: `portfolio_db`
3. Cliquez sur **Créer**
4. Sélectionnez `portfolio_db`
5. Allez dans l'onglet **SQL**
6. Copiez/collez le contenu complet du fichier `setup.sql` situé à la racine du dossier portfolio
7. Cliquez sur **Exécuter**

✅ Les tables seront créées automatiquement avec des données d'exemple!

### Méthode 2 - Via Ligne de Commande

```bash
# Accédez au dossier portfolio
cd c:\xampp\htdocs\portfolio

# Exécutez le script SQL
mysql -u root portfolio_db < setup.sql
```

## Étape 3: Vérifier la Connexion

Éditez le fichier `includes/db.php` et vérifiez:

```php
$host = 'localhost';      // ✓ Correct
$db   = 'portfolio_db';   // ✓ Correct
$user = 'root';           // ✓ Correct
$pass = '';               // ✓ Vide par défaut dans XAMPP
```

## Étape 4: Premiers Identifiants de Connexion

Après l'installation du script SQL:

- 🔑 **Login:** `admin`
- 🔑 **Mot de passe:** `admin123`

## Étape 5: Accès au Portfolio

### 🌐 Page Publique

```
http://localhost/portfolio/public/index.php
```

Vous devriez voir:
- Header avec navigation
- Section héro
- Sections compétences, projets, services
- Formulaire de contact
- Footer

### 👨‍💼 Espace Admin

```
http://localhost/portfolio/admin/login.php
```

Entrez:
- Username: `admin`
- Password: `admin123`

## ⚙️ Configuration Importante

### Changer le Mot de Passe Admin

**TRÈS IMPORTANT:** Changez le mot de passe par défaut!

#### Option A - Utiliser l'utilitaire hash.php

```php
// 1. Éditez c:\xampp\htdocs\portfolio\hash.php
// 2. Remplacez 'admin123' par votre nouveau mot de passe
$password = 'votre_nouveau_mot_de_passe';

// 3. Visitez: http://localhost/portfolio/hash.php
// 4. Copiez le hash généré
```

Puis mettez à jour la base de données:

```bash
# Dans phpMyAdmin:
# 1. Allez dans table admin
# 2. Éditez la ligne de l'utilisateur admin
# 3. Collez le hash dans le champ password_hash
# 4. Sauvegardez
```

### Activer l'Envoi d'Emails (Optionnel)

Pour que les messages de contact soient envoyés par email:

1. Éditez `public/contact.php`
2. Décommentez et configurez:

```php
mail('votre_email@example.com', 
     "Nouveau message: $subject",
     "De: $name ($email)\nTéléphone: $phone\n\n$message");
```

## 📋 Vérification Après Installation

✅ Visitez `http://localhost/portfolio/public/index.php` → Page d'accueil affichée
✅ Formulaire de contact fonctionne → Message enregistré
✅ Admin login → Accès au dashboard
✅ Gestion des projets → CRUD complet
✅ Gestion des compétences → Barre de progression visible
✅ Gestion des services → Affichage avec icônes
✅ Messages → Consultation des messages reçus

## 🐛 Troubleshooting

### "Erreur: Base de données non trouvée"

```
→ La base portfolio_db n'existe pas
→ Solution: Relancez le script setup.sql
```

### "Identifiants incorrects lors de la connexion"

```
→ Vérifiez que la table admin existe
→ Vérifiez que l'utilisateur admin existe
→ Utilisez hash.php pour générer un nouveau mot de passe
```

### "The table doesn't exist"

```
→ Le script setup.sql n'a pas été exécuté complètement
→ Solution: Exécutez-le à nouveau
```

### "Failed to open stream" sur les images

```
→ Le dossier assets/images n'existe pas
→ Solution: Créez-le manuellement
```

## 📂 Structure des Dossiers

```
portfolio/
├── public/              ← Accès public (http://localhost/portfolio/public/)
│   ├── index.php       ← Page d'accueil
│   ├── contact.php     ← Traitement formulaire
│   └── style.css       ← Styles globaux
├── admin/              ← Espace admin (http://localhost/portfolio/admin/)
│   ├── login.php       ← Connexion
│   ├── dashboard.php   ← Tableau de bord
│   ├── projects.php    ← Gestion projets
│   ├── skills.php      ← Gestion compétences
│   ├── services.php    ← Gestion services
│   ├── messages.php    ← Consultation messages
│   ├── auth.php        ← Vérification session
│   └── logout.php      ← Déconnexion
├── includes/
│   └── db.php         ← Configuration BDD
├── assets/
│   └── images/        ← Dossier pour les images
├── setup.sql          ← Script de création BDD
├── hash.php           ← Utilitaire mots de passe
├── README.md          ← Documentation complète
└── INSTALLATION.md    ← Ce fichier
```

## 🔐 Sécurité

- ✓ Connexions MySQL sécurisées (prepared statements)
- ✓ Mots de passe hashés en bcrypt
- ✓ Sessions PHP sécurisées
- ✓ Validation des formulaires côté serveur
- ✓ Protection contre l'injection SQL

**À faire après installation:**
1. Changez le mot de passe admin
2. Supprimez ou sécurisez hash.php
3. Configurez les permissions des dossiers

## ✨ Prochaines Étapes

1. Personnalisez les couleurs dans `public/style.css`
2. Ajoutez vos projets/compétences via l'admin
3. Configurez l'envoi d'emails pour les formulaires
4. Changez les liens sociaux dans le footer
5. Testez sur différents appareils (responsive)

## 📞 Besoin d'Aide?

Consultez le fichier `README.md` pour plus de détails sur les fonctionnalités et l'utilisation.

---

**Installation terminée! 🎉 Votre portfolio est prêt à l'emploi.**
