# 📱 Mon Portfolio - Documentation Complète

## Description

Portfolio professionnel complet avec gestion dynamique du contenu. Comprend une section publique pour présenter vos compétences, projets et services, ainsi qu'un espace administrateur sécurisé pour gérer le contenu.

## 🎯 Caractéristiques

✅ **Front-end moderne et responsive**
- Design professionnel avec dégradés et animations
- Layout adaptatif (mobile, tablette, desktop)
- Navigation fluide et intuitive
- Sections dynamiques (compétences, projets, services)

✅ **Formulaire de contact fonctionnel**
- Validation côté serveur
- Enregistrement des messages en base de données
- Interface épurée et accessible

✅ **Espace administrateur sécurisé**
- Authentification avec session
- Gestion complète des projets (ajouter, modifier, supprimer)
- Gestion des compétences avec barre de progression
- Gestion des services avec icônes
- Consultation des messages reçus
- Dashboard avec statistiques

✅ **Base de données MySQL**
- Tables optimisées
- Données d'exemple incluses
- Support des données dynamiques

## 📁 Structure du Projet

```
portfolio/
├── public/                    # Partie publique
│   ├── index.php             # Page d'accueil
│   ├── contact.php           # Traitement du formulaire
│   └── style.css             # Styles complets
├── admin/                    # Espace administrateur
│   ├── login.php            # Connexion
│   ├── auth.php             # Vérification authentification
│   ├── dashboard.php        # Tableau de bord
│   ├── projects.php         # Gestion des projets
│   ├── skills.php           # Gestion des compétences
│   ├── services.php         # Gestion des services
│   ├── messages.php         # Consultation des messages
│   └── logout.php           # Déconnexion
├── includes/                # Fichiers incluables
│   └── db.php              # Configuration BDD
├── assets/                 # Ressources
│   └── images/            # Dossier pour les images
├── setup.sql              # Script de création des tables
└── hash.php               # Utilitaire pour hasher les mots de passe
```

## 🚀 Installation

### 1. Préparation de la Base de Données

1. Ouvrez phpMyAdmin (http://localhost/phpmyadmin)
2. Créez une base de données nommée `portfolio_db`
3. Sélectionnez la base de données
4. Allez dans l'onglet **SQL**
5. Copiez-collez le contenu du fichier `setup.sql`
6. Cliquez sur **Exécuter**

### 2. Vérification de la Configuration

Editez le fichier `includes/db.php` et vérifiez :

```php
$host = 'localhost';      // Serveur MySQL
$db   = 'portfolio_db';   // Nom de la base
$user = 'root';           // Utilisateur MySQL
$pass = '';               // Mot de passe (vide par défaut)
```

### 3. Premiers Identifiants

**Par défaut après installation:**
- 🔑 **Identifiant:** `admin`
- 🔑 **Mot de passe:** `admin123`

⚠️ **IMPORTANT:** Changez immédiatement le mot de passe après la première connexion!

## 🔐 Changer le Mot de Passe Admin

### Option 1 - Utiliser le fichier hash.php

1. Editez `hash.php` et décommentez les lignes de test
2. Modifiez le nouveau mot de passe souhaité
3. Visitez la page et récupérez le hash affiché
4. Mettez à jour la base de données avec le nouveau hash

### Option 2 - Via phpMyAdmin

1. Ouvrez phpMyAdmin
2. Sélectionnez la base `portfolio_db`
3. Allez dans la table `admin`
4. Cliquez sur le bouton d'édition
5. Modifiez le mot de passe directement

## 📱 Utilisation

### Accès Public

1. Visitez `http://localhost/portfolio/public/index.php`
2. Parcourez les sections:
   - **Accueil** - Présentation
   - **Compétences** - Vos skills avec barre de progression
   - **Projets** - Vos projets réalisés
   - **Services** - Services proposés
   - **Contact** - Formulaire de contact

### Accès Administrateur

1. Visitez `http://localhost/portfolio/admin/login.php`
2. Connectez-vous avec vos identifiants
3. Accédez au dashboard pour gérer le contenu:
   - **Projets**: Ajouter, modifier, supprimer des projets
   - **Compétences**: Gérer vos skills avec niveau (0-100%)
   - **Services**: Ajouter/modifier vos services
   - **Messages**: Consulter les messages de contact reçus
   - **Profil**: Modifier vos informations (à implémenter)

## 🎨 Personnalisation

### Couleurs

Modifiez les variables CSS dans `public/style.css`:

```css
:root {
    --primary-color: #ff7a00;      /* Orange principal */
    --secondary-color: #333333;    /* Gris foncé */
    --light-bg: #f5f5f5;          /* Fond clair */
    /* ... autres variables ... */
}
```

### Contenu

- **Logo/Nom**: Editez dans `public/index.php` la div avec class `logo`
- **Liens sociaux**: Modifiez les URLs dans le footer
- **Email de contact**: Décommentez la fonction mail() dans `public/contact.php`

## 💬 Gestion des Messages

Les messages reçus via le formulaire de contact sont:
- ✅ Validés côté serveur
- ✅ Enregistrés en base de données
- ✅ Consultables dans l'espace admin
- ⚙️ (Optionnel) Envoyés par email si configuré

## 🔧 Maintenance

### Sauvegarder votre Base de Données

1. Ouvrez phpMyAdmin
2. Sélectionnez la base `portfolio_db`
3. Cliquez sur **Exporter**
4. Téléchargez le fichier .sql

### Restaurer une Sauvegarde

1. Ouvrez phpMyAdmin
2. Créez une nouvelle base `portfolio_db_backup`
3. Allez dans **Importer**
4. Sélectionnez votre fichier .sql

## 🐛 Dépannage

### "Erreur connexion BD"

- Vérifiez que MySQL est démarré
- Vérifiez les paramètres dans `includes/db.php`
- Vérifiez que la base `portfolio_db` existe

### "Identifiants incorrects"

- Assurez-vous que la table `admin` a des données
- Vérifiez le mot de passe est bien hashé en bcrypt
- Utilisez `hash.php` pour générer un nouveau hash

### "Table introuvable"

- Exécutez le script `setup.sql` complètement
- Vérifiez que toutes les tables sont créées dans phpMyAdmin

## 📚 Technos Utilisées

- **Backend:** PHP 7.4+
- **Base de données:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Sécurité:** Password Hashing (bcrypt), Prepared Statements, Sessions

## 📄 Licence

Libre d'utilisation pour vos projets personnels et professionnels.

## 👨‍💻 Support

En cas de problème:
1. Vérifiez la configuration MySQL
2. Consultez les erreurs en ouvrant la console du navigateur (F12)
3. Vérifiez les droits d'accès aux fichiers et dossiers

---

**Bon développement! 🎉**
