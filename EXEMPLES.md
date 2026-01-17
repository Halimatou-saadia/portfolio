# 📝 Exemple d'Utilisation du Portfolio

## 1️⃣ Première Connexion Admin

### Accédez à l'interface de login

```
URL: http://localhost/portfolio/admin/login.php

Identifiants par défaut:
├─ Username: admin
└─ Password: admin123
```

## 2️⃣ Tableau de Bord (Dashboard)

Une fois connecté, vous verrez:

```
📊 Statistiques
├─ Nombre de projets
├─ Nombre de compétences
├─ Nombre de services
└─ Nombre de messages reçus

🔧 Gestion du contenu (6 boutons)
├─ 📁 Gérer les projets
├─ ⚡ Gérer les compétences
├─ 💼 Gérer les services
├─ 💬 Voir les messages
├─ 👤 Éditer le profil
└─ 🚪 Se déconnecter
```

## 3️⃣ Ajouter un Projet

### Pas à pas:

1. Cliquez sur **"Gérer les projets"**
2. Remplissez le formulaire:
   ```
   Titre: "Application de Gestion de Tâches"
   Description: "Une application web moderne pour gérer ses tâches quotidiennes avec synchronisation temps réel"
   Lien: "https://github.com/votre-user/todo-app"
   URL de l'image: "https://via.placeholder.com/300x200"
   ```
3. Cliquez sur **"Ajouter"**
4. ✅ Votre projet apparaît dans la liste

### Modifier un projet

1. Cliquez sur le bouton **"✏️ Modifier"** du projet
2. Modifiez les champs souhaités
3. Cliquez sur **"Modifier"**

### Supprimer un projet

1. Cliquez sur le bouton **"🗑️ Supprimer"** du projet
2. Confirmez la suppression
3. ✅ Le projet est supprimé

## 4️⃣ Ajouter une Compétence

### Exemple:

1. Cliquez sur **"Gérer les compétences"**
2. Remplissez:
   ```
   Nom: "JavaScript"
   Niveau: 85
   ```
3. Cliquez sur **"Ajouter"**

### Résultat:

La compétence s'affiche sur la page d'accueil avec:
- Une barre de progression (85%)
- Le pourcentage affiché

**Autres exemples de compétences à ajouter:**

```
├─ PHP - Niveau 90
├─ React - Niveau 80
├─ MySQL - Niveau 85
├─ HTML/CSS - Niveau 95
└─ Git - Niveau 88
```

## 5️⃣ Ajouter un Service

### Exemple - Service 1:

```
Formulaire:
├─ Nom: "Développement Web"
├─ Description: "Création de sites et applications web modernes avec PHP, JavaScript et MySQL"
└─ Icône: "💻"
```

### Exemple - Service 2:

```
Formulaire:
├─ Nom: "Design UI/UX"
├─ Description: "Conception d'interfaces utilisateur attrayantes et intuitives"
└─ Icône: "🎨"
```

### Autres services suggérés:

```
├─ Service 3: "Optimisation SEO" - Icône "📊"
├─ Service 4: "Maintenance" - Icône "🔧"
└─ Service 5: "Support Technique" - Icône "🛠️"
```

## 6️⃣ Consulter les Messages

### Accédez à la page des messages:

1. Cliquez sur **"Voir les messages"** du dashboard
2. Tous les messages reçus via le formulaire de contact s'affichent
3. Chaque message montre:
   ```
   ├─ Nom du visiteur
   ├─ Email de contact
   ├─ Téléphone (si fourni)
   ├─ Sujet du message
   ├─ Contenu du message
   ├─ Date de réception
   └─ Bouton supprimer
   ```

## 7️⃣ Page Publique - Résultat Final

### Visitez: `http://localhost/portfolio/public/index.php`

Vous verrez affichés:

```
1. HEADER NAVIGATION
   ├─ Logo "Portfolio"
   ├─ Lien Accueil
   ├─ Lien Compétences
   ├─ Lien Projets
   ├─ Lien Services
   ├─ Lien Contact
   └─ Lien Admin

2. HERO SECTION
   ├─ Titre: "Bienvenue dans mon Portfolio"
   ├─ Sous-titre: "Développeur passionné..."
   └─ Bouton: "Découvrir mes projets"

3. SECTION COMPÉTENCES
   ├─ JavaScript (85%)
   ├─ PHP (90%)
   ├─ React (80%)
   ├─ MySQL (85%)
   ├─ HTML/CSS (95%)
   └─ Git (88%)

4. SECTION PROJETS
   Affiche tous les projets ajoutés avec:
   ├─ Image/Aperçu
   ├─ Titre
   ├─ Description courte
   └─ Lien "Voir le projet"

5. SECTION SERVICES
   Affiche tous les services avec:
   ├─ Icône émoji
   ├─ Nom du service
   └─ Description

6. FORMULAIRE DE CONTACT
   Champs:
   ├─ Nom (obligatoire)
   ├─ Email (obligatoire)
   ├─ Téléphone (optionnel)
   ├─ Sujet (obligatoire)
   ├─ Message (obligatoire)
   └─ Bouton Envoyer

7. FOOTER
   ├─ Copyright
   └─ Liens sociaux (LinkedIn, GitHub, Twitter)
```

## 8️⃣ Formulaire de Contact - Test

### Testez le formulaire:

1. Sur la page publique, remplissez:
   ```
   Nom: "Jean Dupont"
   Email: "jean@example.com"
   Téléphone: "06 12 34 56 78"
   Sujet: "Demande de développement d'un site"
   Message: "Bonjour, je souhaiterais un site e-commerce..."
   ```

2. Cliquez sur **"Envoyer le message"**

3. ✅ Vous verrez une confirmation

4. Allez dans l'admin → "Voir les messages"
   → Le message est enregistré et consultable!

## 9️⃣ Personnalisation

### Changer les couleurs

Éditez `public/style.css`:

```css
:root {
    --primary-color: #ff7a00;      /* Orange principal */
    --secondary-color: #333333;    /* Gris foncé */
    /* ... etc ... */
}
```

### Modifier le logo/titre

Dans `public/index.php`:

```html
<div class="logo">Votre Nom - Portfolio</div>
```

### Ajouter des liens sociaux

Dans `public/index.php`, modifiez:

```html
<a href="https://linkedin.com/in/votreprofil" target="_blank">LinkedIn</a>
<a href="https://github.com/votreuser" target="_blank">GitHub</a>
<a href="https://twitter.com/votrehandle" target="_blank">Twitter</a>
```

## 🔟 Checklist Complète

- ✅ Installation de la BD effectuée
- ✅ Connexion admin fonctionnelle
- ✅ Au moins 3 compétences ajoutées
- ✅ Au moins 2 projets ajoutés
- ✅ Au moins 3 services ajoutés
- ✅ Formulaire de contact testé
- ✅ Page publique visitée et vérifiée
- ✅ Design responsive testé sur mobile
- ✅ Mot de passe admin changé
- ✅ Portfolio prêt à être montré!

## 💡 Conseils

1. **Images pour projets:** Utilisez des URLs de https://placeholder.com ou vos propres images
2. **Compétences:** Soyez honnête sur vos niveaux (0-100%)
3. **Services:** Listez ce que vous offrez réellement
4. **Messages:** Vérifiez régulièrement la boîte de contact
5. **Maintenance:** Mettez à jour vos projets régulièrement

---

**Votre portfolio est maintenant complètement opérationnel! 🎉**
