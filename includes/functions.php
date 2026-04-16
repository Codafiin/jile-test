<?php
/**
 * Fonctions utilitaires pour l'application
 */

/**
 * Nettoie les entrées utilisateur
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Vérifie si un utilisateur est connecté
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

/**
 * Vérifie le rôle de l'utilisateur
 */
function hasRole($roles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (is_string($roles)) {
        $roles = [$roles];
    }
    
    return in_array($_SESSION['user_role'], $roles);
}

/**
 * Redirige vers une page
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Génère un token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie le token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Formate une date pour l'affichage
 */
function formatDate($date, $format = 'd/m/Y') {
    if (empty($date)) {
        return '';
    }
    $dateTime = new DateTime($date);
    return $dateTime->format($format);
}

/**
 * Formate un montant en euros
 */
function formatMoney($amount) {
    return number_format($amount, 2, ',', ' ') . ' €';
}

/**
 * Upload d'un fichier
 */
function uploadFile($file, $directory, $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx']) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Erreur lors de l\'upload'];
    }
    
    // Vérifier le type de fichier
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedTypes)) {
        return ['success' => false, 'message' => 'Type de fichier non autorisé'];
    }
    
    // Vérifier la taille (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Fichier trop volumineux (max 5MB)'];
    }
    
    // Créer le dossier s'il n'existe pas
    if (!file_exists($directory)) {
        mkdir($directory, 0755, true);
    }
    
    // Générer un nom unique
    $newName = uniqid() . '_' . time() . '.' . $extension;
    $destination = $directory . '/' . $newName;
    
    // Déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'path' => $destination, 'name' => $file['name']];
    }
    
    return ['success' => false, 'message' => 'Erreur lors du déplacement du fichier'];
}

/**
 * Envoie une notification
 */
function sendNotification($pdo, $userId, $type, $title, $message, $priority = 'normal', $url = null) {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type_notification, titre, message, priority, lien_url) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$userId, $type, $title, $message, $priority, $url]);
}

/**
 * Récupère le nombre de notifications non lues
 */
function getUnreadNotificationsCount($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = FALSE");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result['count'];
}

/**
 * Vérifie si une année scolaire est valide
 */
function isValidSchoolYear($year) {
    return preg_match('/^\d{4}-\d{4}$/', $year);
}

/**
 * Obtient l'année scolaire courante
 */
function getCurrentSchoolYear() {
    $currentYear = (int)date('Y');
    $month = (int)date('m');
    
    // Si on est entre janvier et juillet, on est dans l'année scolaire N-1/N
    if ($month < 8) {
        return ($currentYear - 1) . '-' . $currentYear;
    }
    
    // Sinon on est dans l'année scolaire N/N+1
    return $currentYear . '-' . ($currentYear + 1);
}

/**
 * Traduit un niveau scolaire
 */
function getLevelLabel($level) {
    $levels = [
        'CP' => 'Cours Préparatoire',
        'CE1' => 'Cours Élémentaire 1',
        'CE2' => 'Cours Élémentaire 2',
        'CM1' => 'Cours Moyen 1',
        'CM2' => 'Cours Moyen 2'
    ];
    
    return $levels[$level] ?? $level;
}

/**
 * Traduit un trimestre
 */
function getTrimesterLabel($trimester) {
    $trimesters = [
        'T1' => '1er Trimestre',
        'T2' => '2ème Trimestre',
        'T3' => '3ème Trimestre'
    ];
    
    return $trimesters[$trimester] ?? $trimester;
}

/**
 * Calcule la moyenne d'un élève
 */
function calculateStudentAverage($pdo, $studentId, $trimester = null, $schoolYear = null) {
    if (!$schoolYear) {
        $schoolYear = getCurrentSchoolYear();
    }
    
    $sql = "SELECT AVG(valeur * coefficient) / AVG(coefficient) as moyenne 
            FROM grades 
            WHERE student_id = ? AND annee_scolaire = ?";
    $params = [$studentId, $schoolYear];
    
    if ($trimester) {
        $sql .= " AND trimestre = ?";
        $params[] = $trimester;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch();
    
    return $result['moyenne'] ?? 0;
}

/**
 * Vérifie si un email est valide
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Hache un mot de passe
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

/**
 * Vérifie un mot de passe
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Génère un numéro de facture
 */
function generateInvoiceNumber($year = null) {
    if (!$year) {
        $year = date('Y');
    }
    return 'FACT-' . $year . '-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
}

?>
