# ⚡ QUICK START - Guide Rapide

## 🚀 Démarrage en 5 Minutes

### 1️⃣ Créer la Base de Données (2 min)

```bash
# Ouvrez phpMyAdmin: http://localhost/phpmyadmin

1. Cliquez sur "Nouvelle base de données"
2. Nom: portfolio_db
3. Cliquez "Créer"
4. Sélectionnez portfolio_db
5. Allez dans "SQL"
6. Copiez/collez le contenu de: setup.sql
7. Cliquez "Exécuter"
```

✅ **BD prête!**

---

### 2️⃣ Accès Admin (1 min)

```
🔗 URL: http://localhost/portfolio/admin/login.php

👤 Username: admin
🔐 Password: admin123
```

✅ **Connecté!**

---

### 3️⃣ Ajouter du Contenu (2 min)

#### Ajouter une Compétence
1. Dashboard → Gérer les compétences
2. Entrez: "PHP" + niveau "90"
3. Cliquez "Ajouter"

#### Ajouter un Projet
1. Dashboard → Gérer les projets
2. Entrez titre + description
3. Cliquez "Ajouter"

#### Ajouter un Service
1. Dashboard → Gérer les services
2. Entrez nom + description + icône
3. Cliquez "Ajouter"

✅ **Contenu ajouté!**

---

### 4️⃣ Voir le Résultat

```
🌐 URL: http://localhost/portfolio/public/

Vous verrez:
- Votre héro section
- Vos compétences
- Vos projets
- Vos services
- Formulaire de contact
```

✅ **Portfolio en ligne!**

---

## 📚 Documentation Complète

Pour plus de détails:

1. **Installation détaillée** → Lire `INSTALLATION.md`
2. **Exemples d'utilisation** → Lire `EXEMPLES.md`
3. **Fonctionnalités complètes** → Lire `README.md`
4. **Ce qui a été créé** → Lire `COMPLETION.md`

---

## 🔐 Première Chose à Faire

**⚠️ IMPORTANT: Changez votre mot de passe admin!**

1. Éditez `hash.php`
2. Remplacez `'admin123'` par votre mot de passe
3. Visitez `http://localhost/portfolio/hash.php`
4. Copiez le hash généré
5. PhpMyAdmin → table admin → collez le hash
6. Testez la connexion avec votre nouveau mot de passe

---

## 📱 Tester le Portfolio

### Page Publique
```
✅ Accueil     → http://localhost/portfolio/
✅ Compétences → Voir section compétences
✅ Projets     → Voir section projets
✅ Services    → Voir section services
✅ Contact     → Remplissez le formulaire
```

### Espace Admin
```
✅ Connexion   → http://localhost/portfolio/admin/login.php
✅ Dashboard   → Voir statistiques
✅ Projets     → Ajouter/Modifier/Supprimer
✅ Compétences → Ajouter/Modifier/Supprimer
✅ Services    → Ajouter/Modifier/Supprimer
✅ Messages    → Voir les messages reçus
```

---

## ⚙️ Commandes Utiles

### Redémarrer MySQL dans XAMPP
```bash
Windows: Panneau de contrôle XAMPP → Cliquez MySQL (Stop) → Start
Mac/Linux: sudo /Applications/XAMPP/xamppfiles/bin/mysql.server restart
```

### Accéder à la BD en ligne de commande
```bash
mysql -u root
USE portfolio_db;
SHOW TABLES;
```

### Réinitialiser les données
```bash
# Supprimer la BD et relancer setup.sql
DROP DATABASE portfolio_db;
```

---

## 🆘 Problèmes Courants

### ❌ "Base de données non trouvée"
→ Avez-vous créé la BD `portfolio_db`?
→ Avez-vous exécuté `setup.sql`?

### ❌ "Identifiants incorrects"
→ Êtes-vous sûr de l'username/password?
→ Par défaut: admin / admin123

### ❌ "Table doesn't exist"
→ Exécutez `setup.sql` à nouveau

### ❌ "Erreur de connexion MySQL"
→ MySQL est-il démarré?
→ Vérifiez `includes/db.php` (config correcte?)

---

## 💡 Conseils

1. **Images**: Utilisez des URLs (pas d'upload local)
2. **Compétences**: Soyez honnête sur vos niveaux
3. **Sécurité**: Changez votre mot de passe admin!
4. **Maintenance**: Vérifiez les messages régulièrement
5. **Design**: Personnalisez les couleurs en CSS

---

## 📝 Fichiers Clés

```
portfolio/
├── public/
│   ├── index.php        ← Page d'accueil
│   ├── contact.php      ← Formulaire
│   └── style.css        ← Styles
├── admin/
│   ├── login.php        ← Connexion
│   ├── dashboard.php    ← Tableau de bord
│   ├── projects.php     ← Gestion projets
│   ├── skills.php       ← Gestion compétences
│   ├── services.php     ← Gestion services
│   └── messages.php     ← Messages reçus
├── includes/
│   ├── db.php          ← Config BD
│   └── config.php      ← Config générale
└── setup.sql           ← Script BD
```

---

## ✅ Checklist Rapide

- [ ] BD créée et remplie
- [ ] Connexion admin fonctionne
- [ ] Au moins 1 compétence ajoutée
- [ ] Au moins 1 projet ajouté
- [ ] Au moins 1 service ajouté
- [ ] Page publique visitée
- [ ] Formulaire testé
- [ ] Mot de passe changé

---

## 🎯 Les 3 Étapes Essentielles

```
1. Installer la BD
   ↓
2. Se connecter en admin
   ↓
3. Ajouter vos contenus
```

**C'est tout! Votre portfolio est prêt!** 🎉

---

## 🔗 URLs Importantes

```
Page publique:     http://localhost/portfolio/
Page d'accueil:    http://localhost/portfolio/public/index.php
Admin login:       http://localhost/portfolio/admin/login.php
Admin dashboard:   http://localhost/portfolio/admin/dashboard.php
PhpMyAdmin:        http://localhost/phpmyadmin
```

---

**Prêt à commencer? C'est maintenant! 🚀**

*Pour plus d'infos, consultez `README.md` ou `INSTALLATION.md`*
