<?php
/**
 * Tableau de bord utilisateur
 */

session_start();
require_once __DIR__ . '/includes/init.php';

// Vérifier que l'utilisateur est connecté
requireAuth();

$pageTitle = 'Tableau de bord';
$currentPage = 'dashboard';

// Récupérer les informations spécifiques selon le rôle
$userInfo = null;
$stats = [];
$recentNotifications = [];
$upcomingEvents = [];

if (hasRole('parent')) {
    // Récupérer les enfants du parent
    $stmt = $pdo->prepare("SELECT s.*, c.nom as classe_nom, c.niveau 
                           FROM students s
                           LEFT JOIN classes c ON s.classe_id = c.id
                           INNER JOIN parent_student ps ON s.id = ps.student_id
                           WHERE ps.parent_id = (SELECT id FROM parents WHERE user_id = ?)
                           AND s.is_active = TRUE");
    $stmt->execute([$currentUser['id']]);
    $children = $stmt->fetchAll();
    
    // Récupérer les notifications non lues
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = FALSE ORDER BY date_envoi DESC LIMIT 5");
    $stmt->execute([$currentUser['id']]);
    $recentNotifications = $stmt->fetchAll();
    
} elseif (hasRole(['enseignant', 'directeur'])) {
    // Récupérer les classes de l'enseignant
    $stmt = $pdo->prepare("SELECT c.*, COUNT(s.id) as nb_eleves 
                           FROM classes c
                           LEFT JOIN students s ON c.id = s.classe_id AND s.is_active = TRUE
                           WHERE c.teacher_id = (SELECT id FROM teachers WHERE user_id = ?)
                           GROUP BY c.id");
    $stmt->execute([$currentUser['id']]);
    $classes = $stmt->fetchAll();
    
    // Statistiques
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM students WHERE classe_id IN 
                           (SELECT id FROM classes WHERE teacher_id = (SELECT id FROM teachers WHERE user_id = ?))");
    $stmt->execute([$currentUser['id']]);
    $stats['total_students'] = $stmt->fetch()['total'] ?? 0;
    
} elseif (hasRole(['administrateur', 'comptable'])) {
    // Statistiques générales
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM students WHERE is_active = TRUE");
    $stats['total_students'] = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM teachers WHERE statut = 'actif'");
    $stats['total_teachers'] = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM classes WHERE annee_scolaire = ?", [getCurrentSchoolYear()]);
    $stmt->execute([getCurrentSchoolYear()]);
    $stats['total_classes'] = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM enrollments WHERE statut = 'en_cours'");
    $stats['pending_enrollments'] = $stmt->fetch()['total'] ?? 0;
    
    // Inscriptions en attente
    $stmt = $pdo->query("SELECT e.*, s.nom as student_nom, s.prenom as student_prenom 
                         FROM enrollments e
                         LEFT JOIN students s ON e.student_id = s.id
                         WHERE e.statut = 'en_cours'
                         ORDER BY e.submitted_at DESC
                         LIMIT 10");
    $pendingEnrollments = $stmt->fetchAll();
}

// Événements à venir (pour tous)
$stmt = $pdo->prepare("SELECT * FROM events WHERE is_published = TRUE AND date_debut >= NOW() ORDER BY date_debut ASC LIMIT 5");
$stmt->execute();
$upcomingEvents = $stmt->fetchAll();

ob_start();
?>

<div class="dashboard" style="padding: 2rem 0;">
    <div class="container">
        <!-- En-tête -->
        <div class="d-flex justify-between align-center mb-6" style="flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="color: #1f2937; margin-bottom: 0.5rem;">
                    Bonjour, <?= htmlspecialchars($currentUser['parent_prenom'] ?? $currentUser['teacher_prenom'] ?? $currentUser['email']) ?> 👋
                </h1>
                <p style="color: #6b7280;">
                    <?= ucfirst($currentUser['role']) ?> - Année scolaire <?= getCurrentSchoolYear() ?>
                </p>
            </div>
            <div>
                <span class="badge badge-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                    <?= getLevelLabel($currentUser['role'] ?? '') ?>
                </span>
            </div>
        </div>
        
        <?php if (hasRole('parent')): ?>
        <!-- Espace Parent -->
        <div class="row">
            <!-- Mes enfants -->
            <div class="col-8" style="margin-bottom: 2rem;">
                <div class="card">
                    <div class="card-header d-flex justify-between align-center">
                        <h2 class="card-title">Mes enfants</h2>
                        <a href="/children.php" class="btn btn-outline btn-sm">Voir tout</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($children)): ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">
                            Aucun enfant inscrit pour le moment.
                        </p>
                        <?php else: ?>
                        <div class="row">
                            <?php foreach ($children as $child): ?>
                            <div class="col-6 mb-4">
                                <div class="card" style="border: 1px solid #e5e7eb;">
                                    <div class="card-body text-center">
                                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                                    border-radius: 50%; display: flex; align-items: center; justify-content: center; 
                                                    margin: 0 auto 1rem; color: white; font-size: 2rem; font-weight: bold;">
                                            <?= strtoupper(substr($child['prenom'], 0, 1)) ?>
                                        </div>
                                        <h3 style="color: #1f2937; margin-bottom: 0.25rem;">
                                            <?= htmlspecialchars($child['prenom'] . ' ' . $child['nom']) ?>
                                        </h3>
                                        <p style="color: #6b7280; font-size: 0.95rem; margin-bottom: 0.5rem;">
                                            <?= getLevelLabel($child['niveau']) ?> - <?= htmlspecialchars($child['classe_nom']) ?>
                                        </p>
                                        <a href="/child.php?id=<?= $child['id'] ?>" class="btn btn-outline btn-sm">
                                            Voir le dossier
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Notifications -->
            <div class="col-4" style="margin-bottom: 2rem;">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Notifications</h2>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <?php if (empty($recentNotifications)): ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">
                            Aucune notification
                        </p>
                        <?php else: ?>
                        <div class="notification-list">
                            <?php foreach ($recentNotifications as $notif): ?>
                            <div class="notification-item" 
                                 data-notification-id="<?= $notif['id'] ?>" 
                                 style="padding: 1rem; border-bottom: 1px solid #e5e7eb; cursor: pointer; transition: background-color 0.2s;"
                                 onmouseover="this.style.backgroundColor='#f9fafb'"
                                 onmouseout="this.style.backgroundColor='white'">
                                <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                                    <div style="font-size: 1.25rem;">
                                        <?php
                                        switch($notif['type_notification']) {
                                            case 'absence': echo '⚠️'; break;
                                            case 'paiement': echo '💰'; break;
                                            case 'evenement': echo '📅'; break;
                                            case 'message': echo '✉️'; break;
                                            default: echo '📢';
                                        }
                                        ?>
                                    </div>
                                    <div style="flex: 1;">
                                        <h4 style="color: #1f2937; font-size: 0.95rem; margin-bottom: 0.25rem;">
                                            <?= htmlspecialchars($notif['titre']) ?>
                                        </h4>
                                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                            <?= htmlspecialchars(substr($notif['message'], 0, 80)) ?>...
                                        </p>
                                        <span style="font-size: 0.75rem; color: #9ca3af;">
                                            <?= formatDate($notif['date_envoi'], 'd/m/Y à H:i') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <?php elseif (hasRole(['enseignant', 'directeur'])): ?>
        <!-- Espace Enseignant -->
        <div class="row">
            <!-- Statistiques -->
            <div class="col-12 mb-6">
                <div class="row">
                    <div class="col-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <div style="font-size: 2.5rem; color: #667eea; margin-bottom: 0.5rem;">👨‍🎓</div>
                                <div style="font-size: 2rem; font-weight: bold; color: #1f2937;"><?= $stats['total_students'] ?? 0 ?></div>
                                <div style="color: #6b7280; font-size: 0.95rem;">Élèves</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <div style="font-size: 2.5rem; color: #10b981; margin-bottom: 0.5rem;">📚</div>
                                <div style="font-size: 2rem; font-weight: bold; color: #1f2937;"><?= count($classes) ?></div>
                                <div style="color: #6b7280; font-size: 0.95rem;">Classes</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mes classes -->
            <div class="col-8" style="margin-bottom: 2rem;">
                <div class="card">
                    <div class="card-header d-flex justify-between align-center">
                        <h2 class="card-title">Mes classes</h2>
                        <a href="/classes.php" class="btn btn-outline btn-sm">Gérer</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($classes)): ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">
                            Aucune classe assignée
                        </p>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Classe</th>
                                        <th>Niveau</th>
                                        <th>Année</th>
                                        <th>Élèves</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($classes as $classe): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($classe['nom']) ?></strong></td>
                                        <td><?= getLevelLabel($classe['niveau']) ?></td>
                                        <td><?= htmlspecialchars($classe['annee_scolaire']) ?></td>
                                        <td><span class="badge badge-info"><?= $classe['nb_eleves'] ?></span></td>
                                        <td>
                                            <a href="/class.php?id=<?= $classe['id'] ?>" class="btn btn-sm btn-outline">Voir</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <?php elseif (hasRole(['administrateur', 'comptable'])): ?>
        <!-- Espace Administrateur -->
        <div class="row">
            <!-- Statistiques -->
            <div class="col-12 mb-6">
                <div class="row">
                    <div class="col-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <div style="font-size: 2.5rem; color: #667eea; margin-bottom: 0.5rem;">👨‍🎓</div>
                                <div style="font-size: 2rem; font-weight: bold; color: #1f2937;"><?= $stats['total_students'] ?? 0 ?></div>
                                <div style="color: #6b7280; font-size: 0.95rem;">Élèves</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <div style="font-size: 2.5rem; color: #10b981; margin-bottom: 0.5rem;">👩‍🏫</div>
                                <div style="font-size: 2rem; font-weight: bold; color: #1f2937;"><?= $stats['total_teachers'] ?? 0 ?></div>
                                <div style="color: #6b7280; font-size: 0.95rem;">Enseignants</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <div style="font-size: 2.5rem; color: #f59e0b; margin-bottom: 0.5rem;">🏫</div>
                                <div style="font-size: 2rem; font-weight: bold; color: #1f2937;"><?= $stats['total_classes'] ?? 0 ?></div>
                                <div style="color: #6b7280; font-size: 0.95rem;">Classes</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <div style="font-size: 2.5rem; color: #ef4444; margin-bottom: 0.5rem;">📝</div>
                                <div style="font-size: 2rem; font-weight: bold; color: #1f2937;"><?= $stats['pending_enrollments'] ?? 0 ?></div>
                                <div style="color: #6b7280; font-size: 0.95rem;">Inscriptions en attente</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Inscriptions en attente -->
            <div class="col-8" style="margin-bottom: 2rem;">
                <div class="card">
                    <div class="card-header d-flex justify-between align-center">
                        <h2 class="card-title">Inscriptions en attente</h2>
                        <a href="/enrollments.php" class="btn btn-outline btn-sm">Tout voir</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($pendingEnrollments)): ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">
                            Aucune inscription en attente
                        </p>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Élève</th>
                                        <th>Niveau</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pendingEnrollments as $enrollment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($enrollment['student_prenom'] . ' ' . $enrollment['student_nom']) ?></td>
                                        <td><?= getLevelLabel($enrollment['niveau_souhaite']) ?></td>
                                        <td><?= formatDate($enrollment['submitted_at'], 'd/m/Y') ?></td>
                                        <td><span class="badge badge-warning"><?= $enrollment['statut'] ?></span></td>
                                        <td>
                                            <a href="/enrollment.php?id=<?= $enrollment['id'] ?>" class="btn btn-sm btn-outline">Voir</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Événements à venir (commun à tous) -->
        <?php if (!empty($upcomingEvents)): ?>
        <div class="row mt-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-between align-center">
                        <h2 class="card-title">Événements à venir</h2>
                        <a href="/events.php" class="btn btn-outline btn-sm">Voir le calendrier</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach (array_slice($upcomingEvents, 0, 3) as $event): ?>
                            <div class="col-4 mb-4">
                                <div style="display: flex; gap: 1rem; padding: 1rem; border: 1px solid #e5e7eb; border-radius: 0.5rem;">
                                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                                color: white; padding: 0.75rem; border-radius: 0.5rem; text-align: center; min-width: 70px;">
                                        <div style="font-size: 1.25rem; font-weight: bold;">
                                            <?= date('d', strtotime($event['date_debut'])) ?>
                                        </div>
                                        <div style="font-size: 0.75rem; text-transform: uppercase;">
                                            <?= date('M', strtotime($event['date_debut'])) ?>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 style="color: #1f2937; margin-bottom: 0.25rem; font-size: 1rem;">
                                            <?= htmlspecialchars($event['titre']) ?>
                                        </h4>
                                        <p style="color: #6b7280; font-size: 0.875rem;">
                                            <?= date('H\h00', strtotime($event['date_debut'])) ?>
                                            <?php if ($event['lieu']): ?>
                                            • <?= htmlspecialchars($event['lieu']) ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/includes/header.php';
?>
