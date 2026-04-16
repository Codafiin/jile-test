<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'École Primaire Moderne' ?> - Gestion Scolaire</title>
    <meta name="description" content="<?= $pageDescription ?? 'Application de gestion scolaire pour établissement primaire' ?>">
    
    <!-- Favicon -->
    <link rel="icon" href="/assets/images/favicon.ico">
    
    <!-- Styles -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Scripts -->
    <script src="/assets/js/app.js" defer></script>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <a href="/" class="logo">
                <span>🏫</span>
                <span><?= $schoolName ?? 'École Primaire Moderne' ?></span>
            </a>
            
            <button class="mobile-menu-btn" aria-label="Menu">
                ☰
            </button>
            
            <ul class="nav-menu">
                <?php if (isset($currentUser)): ?>
                    <li><a href="/dashboard.php" class="nav-link <?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">Tableau de bord</a></li>
                    
                    <?php if (hasRole(['parent'])): ?>
                        <li><a href="/children.php" class="nav-link <?= ($currentPage ?? '') === 'children' ? 'active' : '' ?>">Mes enfants</a></li>
                        <li><a href="/messages.php" class="nav-link <?= ($currentPage ?? '') === 'messages' ? 'active' : '' ?>">Messages</a></li>
                        <li><a href="/payments.php" class="nav-link <?= ($currentPage ?? '') === 'payments' ? 'active' : '' ?>">Paiements</a></li>
                    <?php endif; ?>
                    
                    <?php if (hasRole(['enseignant', 'directeur'])): ?>
                        <li><a href="/classes.php" class="nav-link <?= ($currentPage ?? '') === 'classes' ? 'active' : '' ?>">Classes</a></li>
                        <li><a href="/students.php" class="nav-link <?= ($currentPage ?? '') === 'students' ? 'active' : '' ?>">Élèves</a></li>
                        <li><a href="/grades.php" class="nav-link <?= ($currentPage ?? '') === 'grades' ? 'active' : '' ?>">Notes</a></li>
                    <?php endif; ?>
                    
                    <?php if (hasRole(['administrateur', 'comptable', 'directeur'])): ?>
                        <li><a href="/enrollments.php" class="nav-link <?= ($currentPage ?? '') === 'enrollments' ? 'active' : '' ?>">Inscriptions</a></li>
                        <li><a href="/finance.php" class="nav-link <?= ($currentPage ?? '') === 'finance' ? 'active' : '' ?>">Finance</a></li>
                    <?php endif; ?>
                    
                    <li><a href="/profile.php" class="nav-link">Profil</a></li>
                    <li><a href="/logout.php" class="nav-btn">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="/" class="nav-link <?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>">Accueil</a></li>
                    <li><a href="/about.php" class="nav-link <?= ($currentPage ?? '') === 'about' ? 'active' : '' ?>">À propos</a></li>
                    <li><a href="/programs.php" class="nav-link <?= ($currentPage ?? '') === 'programs' ? 'active' : '' ?>">Programmes</a></li>
                    <li><a href="/news.php" class="nav-link <?= ($currentPage ?? '') === 'news' ? 'active' : '' ?>">Actualités</a></li>
                    <li><a href="/contact.php" class="nav-link <?= ($currentPage ?? '') === 'contact' ? 'active' : '' ?>">Contact</a></li>
                    <li><a href="/enrollment.php" class="nav-btn">Inscription</a></li>
                    <li><a href="/login.php" class="nav-btn">Connexion</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    
    <!-- Contenu principal -->
    <main class="main-content">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="container mt-4">
                <div class="alert alert-success">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                </div>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="container mt-4">
                <div class="alert alert-error">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                </div>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['warning'])): ?>
            <div class="container mt-4">
                <div class="alert alert-warning">
                    <?= htmlspecialchars($_SESSION['warning']) ?>
                </div>
            </div>
            <?php unset($_SESSION['warning']); ?>
        <?php endif; ?>
        
        <?php echo $content ?? ''; ?>
    </main>
    
    <!-- Footer -->
    <footer class="footer mt-8" style="background-color: #1f2937; color: white; padding: 3rem 0;">
        <div class="container">
            <div class="row">
                <div class="col-4">
                    <h3 style="margin-bottom: 1rem;"><?= $schoolName ?? 'École Primaire Moderne' ?></h3>
                    <p style="color: #9ca3af; line-height: 1.8;">
                        <?= $schoolAddress ?? '123 Rue de l\'Éducation' ?><br>
                        <?= $schoolPostal ?? '75000' ?> <?= $schoolCity ?? 'Paris' ?><br>
                        Tél: <?= $schoolPhone ?? '01 23 45 67 89' ?><br>
                        Email: <?= $schoolEmail ?? 'contact@ecole-primaire.fr' ?>
                    </p>
                </div>
                
                <div class="col-4">
                    <h3 style="margin-bottom: 1rem;">Liens rapides</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 0.5rem;"><a href="/" style="color: #9ca3af;">Accueil</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="/about.php" style="color: #9ca3af;">À propos</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="/programs.php" style="color: #9ca3af;">Programmes</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="/enrollment.php" style="color: #9ca3af;">Inscription</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="/contact.php" style="color: #9ca3af;">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-4">
                    <h3 style="margin-bottom: 1rem;">Horaires</h3>
                    <p style="color: #9ca3af; line-height: 1.8;">
                        Lundi au Vendredi<br>
                        8h30 - 16h30<br>
                        <br>
                        Garderie:<br>
                        7h30 - 8h30 / 16h30 - 18h30
                    </p>
                </div>
            </div>
            
            <div style="border-top: 1px solid #374151; margin-top: 2rem; padding-top: 2rem; text-align: center; color: #9ca3af;">
                <p>&copy; <?= date('Y') ?> <?= $schoolName ?? 'École Primaire Moderne' ?>. Tous droits réservés.</p>
                <p style="margin-top: 0.5rem; font-size: 0.875rem;">
                    <a href="/mentions-legales.php" style="color: #9ca3af;">Mentions légales</a> | 
                    <a href="/confidentialite.php" style="color: #9ca3af;">Politique de confidentialité</a>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
