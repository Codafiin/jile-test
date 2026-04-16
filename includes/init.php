<?php
/**
 * Initialisation de l'application
 * Session, chargement des configurations et fonctions utilitaires
 */

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Charger la configuration de la base de données
require_once __DIR__ . '/../config/database.php';

// Charger les fonctions utilitaires
require_once __DIR__ . '/functions.php';

// Définir le fuseau horaire
date_default_timezone_set('Europe/Paris');

// Définir l'encodage
mb_internal_encoding('UTF-8');

// Vérifier la connexion utilisateur
$currentUser = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT u.*, p.nom as parent_nom, p.prenom as parent_prenom,
                                  t.nom as teacher_nom, t.prenom as teacher_prenom
                           FROM users u
                           LEFT JOIN parents p ON u.id = p.user_id
                           LEFT JOIN teachers t ON u.id = t.user_id
                           WHERE u.id = ? AND u.is_active = TRUE");
    $stmt->execute([$_SESSION['user_id']]);
    $currentUser = $stmt->fetch();
}

// Fonction pour vérifier l'authentification
function requireAuth() {
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
}

// Fonction pour vérifier le rôle
function requireRole($roles) {
    requireAuth();
    
    if (!hasRole($roles)) {
        $_SESSION['error'] = "Vous n'avez pas les permissions nécessaires.";
        redirect('/dashboard.php');
    }
}

?>
