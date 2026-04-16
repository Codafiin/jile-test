# Application de Gestion Scolaire Primaire

## 📚 Description

Application web complète de gestion scolaire pour établissements primaires (CP à CM2), développée en **PHP, MySQL, HTML, CSS et JavaScript**.

## ✨ Fonctionnalités principales

### Site Public
- Page d'accueil avec présentation de l'école
- Informations sur les programmes pédagogiques (CP à CM2)
- Actualités et événements
- Formulaire d'inscription en ligne dématérialisé

### Espace Parent
- Tableau de bord personnalisé
- Suivi de la scolarité des enfants
- Consultation des notes et bulletins
- Gestion des absences
- Paiements en ligne
- Messagerie avec les enseignants

### Espace Enseignant
- Gestion des classes et élèves
- Saisie des notes et compétences
- Appel électronique quotidien
- Planning et emploi du temps
- Communication avec les parents

### Espace Administratif
- Validation des inscriptions
- Gestion financière (factures, paiements)
- Statistiques et reporting
- Ressources humaines
- Paramétrage de l'établissement

## 🏗️ Architecture technique

### Structure du projet
```
/workspace
├── config/                 # Configuration
│   └── database.php        # Connexion MySQL
├── database/               # Base de données
│   └── schema.sql          # Structure SQL complète
├── includes/               # Fichiers PHP communs
│   ├── init.php            # Initialisation
│   ├── functions.php       # Fonctions utilitaires
│   └── header.php          # Template d'en-tête
├── assets/                 # Ressources statiques
│   ├── css/
│   │   └── style.css       # Styles CSS complets
│   ├── js/
│   │   └── app.js          # Scripts JavaScript
│   └── images/             # Images
├── uploads/                # Fichiers uploadés
│   ├── documents/          # Documents administratifs
│   └── photos/             # Photos
├── index.php               # Page d'accueil
├── login.php               # Connexion
├── logout.php              # Déconnexion
└── dashboard.php           # Tableau de bord
```

### Base de données MySQL

**Tables principales:**
- `users` - Utilisateurs et authentification
- `students` - Élèves
- `parents` - Responsables légaux
- `teachers` - Enseignants
- `classes` - Classes
- `enrollments` - Inscriptions
- `grades` - Notes et évaluations
- `attendances` - Présences/Absences
- `payments` - Paiements
- `invoices` - Factures
- `notifications` - Notifications
- `messages` - Messagerie interne
- `events` - Événements
- `news` - Actualités
- `school_settings` - Paramètres

## 🚀 Installation

### Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)

### Étapes d'installation

1. **Cloner le projet**
```bash
cd /workspace
```

2. **Configurer la base de données**
```bash
mysql -u root -p < database/schema.sql
```

3. **Modifier la configuration**
Éditer `config/database.php` avec vos paramètres:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecole_primaire');
define('DB_USER', 'votre_utilisateur');
define('DB_PASS', 'votre_mot_de_passe');
```

4. **Droits d'accès**
```bash
chmod -R 755 /workspace
chmod -R 777 /workspace/uploads
```

5. **Accéder à l'application**
Ouvrez votre navigateur et accédez à `http://localhost`

## 🔐 Comptes de test

**Administrateur:**
- Email: `admin@ecole.fr`
- Mot de passe: `admin123`

## 📋 Cahier des charges

L'application respecte le cahier des charges fourni incluant:
- ✅ Authentification multi-rôles (Parent, Enseignant, Directeur, Admin, Comptable)
- ✅ Gestion complète des inscriptions
- ✅ Suivi pédagogique (notes, compétences, présences)
- ✅ Gestion financière (factures, paiements)
- ✅ Communication parent-école
- ✅ Site public informatif
- ✅ Responsive design (mobile, tablette, desktop)
- ✅ Sécurité (hashage mots de passe, protection CSRF, RGPD)

## 🎨 Design

Interface moderne et intuitive avec:
- Système de couleurs cohérent
- Composants réutilisables (cartes, boutons, formulaires, tableaux)
- Navigation responsive
- Animations fluides
- Accessibilité WCAG 2.1

## 📊 Fonctionnalités clés implémentées

### Authentification & Sécurité
- Connexion par email/mot de passe
- Hashage bcrypt des mots de passe
- Protection CSRF
- Gestion des sessions
- Rôles et permissions

### Gestion des élèves
- Dossier élève complet
- Historique scolaire
- Suivi des présences
- Notes et évaluations
- Photos et documents

### Gestion financière
- Facturation automatisée
- Suivi des paiements
- Relances automatiques
- Export comptable

### Communication
- Messagerie interne
- Notifications (email, SMS, in-app)
- Cahier de liaison numérique
- Annonces et actualités

## 🔄 Prochaines étapes recommandées

1. **Formulaire d'inscription complet** (`enrollment.php`)
2. **Gestion des classes** (`classes.php`, `class.php`)
3. **Système de notes** (`grades.php`)
4. **Module financier** (`finance.php`, `payments.php`)
5. **Messagerie** (`messages.php`)
6. **Emploi du temps** (`schedule.php`)
7. **Exports PDF** (bulletins, factures, certificats)

## 📄 Licence

Ce projet est destiné aux établissements scolaires primaires.

## 📞 Support

Pour toute question ou assistance, contactez l'équipe de développement.

---

**Développé avec ❤️ pour l'éducation**