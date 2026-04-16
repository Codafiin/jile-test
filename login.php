<?php
/**
 * Page de connexion
 */

session_start();

// Si déjà connecté, rediriger vers le dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: /dashboard.php');
    exit;
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Connexion';
$currentPage = 'login';

$error = '';
$email = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Vérifier le token CSRF
    if (!verifyCSRFToken($csrf_token)) {
        $error = 'Erreur de sécurité. Veuillez réessayer.';
    } elseif (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } elseif (!isValidEmail($email)) {
        $error = 'Adresse email invalide.';
    } else {
        // Vérifier les identifiants
        $stmt = $pdo->prepare("SELECT u.*, p.nom as parent_nom, p.prenom as parent_prenom,
                                      t.nom as teacher_nom, t.prenom as teacher_prenom
                               FROM users u
                               LEFT JOIN parents p ON u.id = p.user_id
                               LEFT JOIN teachers t ON u.id = t.user_id
                               WHERE u.email = ? AND u.is_active = TRUE");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password_hash'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['parent_nom'] ?? $user['teacher_nom'] ?? '';
            
            // Mettre à jour la date de dernière connexion
            $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            // Rediriger selon le rôle
            switch ($user['role']) {
                case 'parent':
                    header('Location: /dashboard.php');
                    break;
                case 'enseignant':
                case 'directeur':
                    header('Location: /dashboard.php');
                    break;
                case 'administrateur':
                case 'comptable':
                    header('Location: /dashboard.php');
                    break;
                default:
                    header('Location: /dashboard.php');
            }
            exit;
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    }
}

ob_start();
?>

<div class="login-page" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 450px;">
        <div class="card-body" style="padding: 3rem;">
            <div class="text-center mb-6">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏫</div>
                <h1 style="color: #1f2937; margin-bottom: 0.5rem;">Connexion</h1>
                <p style="color: #6b7280;">Accédez à votre espace personnel</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" data-validate>
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                
                <div class="form-group">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="votre@email.fr"
                           value="<?= htmlspecialchars($email) ?>"
                           required
                           autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-control" 
                           placeholder="Votre mot de passe"
                           required>
                    <div style="text-align: right; margin-top: 0.5rem;">
                        <a href="/forgot-password.php" style="font-size: 0.875rem; color: #667eea;">Mot de passe oublié ?</a>
                    </div>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="remember" style="width: auto;">
                        <span style="font-size: 0.95rem; color: #4b5563;">Se souvenir de moi</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Se connecter
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e5e7eb;">
                <p style="color: #6b7280; font-size: 0.95rem; margin-bottom: 1rem;">
                    Pas encore de compte ?
                </p>
                <a href="/enrollment.php" class="btn btn-outline btn-block">
                    Inscrire mon enfant
                </a>
            </div>
            
            <div style="margin-top: 2rem; text-align: center; font-size: 0.875rem; color: #9ca3af;">
                <p>Compte de test administrateur :</p>
                <p style="font-family: monospace; background: #f3f4f6; padding: 0.25rem 0.5rem; border-radius: 0.25rem; display: inline-block; margin-top: 0.25rem;">
                    admin@ecole.fr / admin123
                </p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/includes/header.php';
?>
