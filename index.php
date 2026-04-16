<?php
/**
 * Page d'accueil - Site public
 */

session_start();
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Accueil';
$currentPage = 'home';

// Récupérer les paramètres de l'école
$stmt = $pdo->query("SELECT cle_param, valeur FROM school_settings");
$settings = [];
while ($row = $stmt->fetch()) {
    $settings[$row['cle_param']] = $row['valeur'];
}

$schoolName = $settings['nom_ecole'] ?? 'École Primaire Moderne';
$schoolAddress = $settings['adresse_ecole'] ?? '';
$schoolPhone = $settings['telephone_ecole'] ?? '';
$schoolEmail = $settings['email_ecole'] ?? '';

// Récupérer les dernières actualités
$stmt = $pdo->prepare("SELECT * FROM news WHERE is_published = TRUE ORDER BY published_at DESC LIMIT 3");
$stmt->execute();
$news = $stmt->fetchAll();

// Récupérer les prochains événements
$stmt = $pdo->prepare("SELECT * FROM events WHERE is_published = TRUE AND date_debut >= NOW() ORDER BY date_debut ASC LIMIT 5");
$stmt->execute();
$events = $stmt->fetchAll();

ob_start();
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 5rem 0;">
    <div class="container text-center">
        <h1 style="font-size: 3rem; margin-bottom: 1.5rem; font-weight: bold;">
            Bienvenue à <?= htmlspecialchars($schoolName) ?>
        </h1>
        <p style="font-size: 1.25rem; margin-bottom: 2rem; max-width: 800px; margin-left: auto; margin-right: auto; opacity: 0.95;">
            Un établissement engagé pour la réussite et l'épanouissement de chaque enfant, 
            du CP au CM2, dans un environnement bienveillant et stimulant.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="/enrollment.php" class="btn btn-lg" style="background-color: white; color: #667eea; font-weight: 600;">
                Inscrire mon enfant
            </a>
            <a href="/about.php" class="btn btn-lg btn-outline" style="border-color: white; color: white;">
                Découvrir l'école
            </a>
        </div>
    </div>
</section>

<!-- Présentation -->
<section class="presentation py-8" style="padding: 4rem 0;">
    <div class="container">
        <div class="row">
            <div class="col-6" style="margin-bottom: 2rem;">
                <h2 style="font-size: 2rem; margin-bottom: 1.5rem; color: #1f2937;">Notre projet pédagogique</h2>
                <p style="line-height: 1.8; color: #4b5563; margin-bottom: 1rem;">
                    Notre école place l'enfant au cœur de son apprentissage. Nous croyons en une pédagogie 
                    active qui favorise l'autonomie, la curiosité et la confiance en soi.
                </p>
                <p style="line-height: 1.8; color: #4b5563; margin-bottom: 1rem;">
                    Nos enseignants qualifiés accompagnent chaque élève dans son parcours scolaire, 
                    en adaptant leurs méthodes aux besoins individuels tout en respectant les programmes 
                    officiels de l'Éducation Nationale.
                </p>
                <ul style="list-style: none; padding: 0; margin-top: 2rem;">
                    <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="color: #10b981; font-size: 1.25rem;">✓</span>
                        <span>Classes à effectifs réduits (max 25 élèves)</span>
                    </li>
                    <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="color: #10b981; font-size: 1.25rem;">✓</span>
                        <span>Enseignants expérimentés et passionnés</span>
                    </li>
                    <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="color: #10b981; font-size: 1.25rem;">✓</span>
                        <span>Activités périscolaires variées</span>
                    </li>
                    <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="color: #10b981; font-size: 1.25rem;">✓</span>
                        <span>Cantine avec produits locaux et bio</span>
                    </li>
                    <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="color: #10b981; font-size: 1.25rem;">✓</span>
                        <span>Garderie matin et soir</span>
                    </li>
                </ul>
            </div>
            <div class="col-6">
                <div class="card" style="height: 100%;">
                    <img src="/assets/images/ecole-hero.jpg" alt="École" style="width: 100%; height: 400px; object-fit: cover;" 
                         onerror="this.src='https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&h=600&fit=crop'">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Niveaux scolaires -->
<section class="levels" style="background-color: #f9fafb; padding: 4rem 0;">
    <div class="container">
        <h2 style="text-align: center; font-size: 2rem; margin-bottom: 3rem; color: #1f2937;">Nos niveaux scolaires</h2>
        
        <div class="row">
            <?php
            $levels = [
                ['code' => 'CP', 'nom' => 'Cours Préparatoire', 'age' => '6-7 ans', 'desc' => 'Apprentissage de la lecture et de l\'écriture'],
                ['code' => 'CE1', 'nom' => 'Cours Élémentaire 1', 'age' => '7-8 ans', 'desc' => 'Consolidation des fondamentaux'],
                ['code' => 'CE2', 'nom' => 'Cours Élémentaire 2', 'age' => '8-9 ans', 'desc' => 'Approfondissement des connaissances'],
                ['code' => 'CM1', 'nom' => 'Cours Moyen 1', 'age' => '9-10 ans', 'desc' => 'Préparation au cycle 3'],
                ['code' => 'CM2', 'nom' => 'Cours Moyen 2', 'age' => '10-11 ans', 'desc' => 'Préparation au collège']
            ];
            
            foreach ($levels as $level):
            ?>
            <div class="col-4" style="margin-bottom: 1.5rem;">
                <div class="card" style="text-align: center; transition: transform 0.2s ease;" 
                     onmouseover="this.style.transform='translateY(-5px)'" 
                     onmouseout="this.style.transform='translateY(0)'">
                    <div class="card-body">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                    border-radius: 50%; display: flex; align-items: center; justify-content: center; 
                                    margin: 0 auto 1rem; color: white; font-size: 1.5rem; font-weight: bold;">
                            <?= $level['code'] ?>
                        </div>
                        <h3 style="color: #1f2937; margin-bottom: 0.5rem;"><?= htmlspecialchars($level['nom']) ?></h3>
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.5rem;"><?= $level['age'] ?></p>
                        <p style="color: #4b5563; font-size: 0.95rem;"><?= $level['desc'] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Actualités -->
<?php if (!empty($news)): ?>
<section class="news" style="padding: 4rem 0;">
    <div class="container">
        <h2 style="text-align: center; font-size: 2rem; margin-bottom: 3rem; color: #1f2937;">Dernières actualités</h2>
        
        <div class="row">
            <?php foreach ($news as $item): ?>
            <div class="col-4" style="margin-bottom: 1.5rem;">
                <div class="card" style="height: 100%;">
                    <?php if ($item['image']): ?>
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['titre']) ?>" 
                         style="width: 100%; height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <h3 style="color: #1f2937; margin-bottom: 0.75rem; font-size: 1.125rem;">
                            <?= htmlspecialchars($item['titre']) ?>
                        </h3>
                        <p style="color: #6b7280; font-size: 0.95rem; line-height: 1.6;">
                            <?= htmlspecialchars(substr($item['resume'] ?? $item['contenu'], 0, 150)) ?>...
                        </p>
                        <a href="/news.php?id=<?= $item['id'] ?>" class="btn btn-outline btn-sm mt-4" style="display: inline-block;">
                            Lire la suite
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-6">
            <a href="/news.php" class="btn btn-primary">Voir toutes les actualités</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Événements -->
<?php if (!empty($events)): ?>
<section class="events" style="background-color: #f9fafb; padding: 4rem 0;">
    <div class="container">
        <h2 style="text-align: center; font-size: 2rem; margin-bottom: 3rem; color: #1f2937;">Prochains événements</h2>
        
        <div style="max-width: 800px; margin: 0 auto;">
            <?php foreach ($events as $event): ?>
            <div class="card mb-4" style="display: flex; gap: 1.5rem; padding: 1.5rem; align-items: center;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                            color: white; padding: 1rem; border-radius: 0.5rem; text-align: center; min-width: 80px;">
                    <div style="font-size: 1.5rem; font-weight: bold;">
                        <?= date('d', strtotime($event['date_debut'])) ?>
                    </div>
                    <div style="font-size: 0.875rem; text-transform: uppercase;">
                        <?= date('M', strtotime($event['date_debut'])) ?>
                    </div>
                </div>
                <div style="flex: 1;">
                    <h3 style="color: #1f2937; margin-bottom: 0.5rem;"><?= htmlspecialchars($event['titre']) ?></h3>
                    <p style="color: #6b7280; font-size: 0.95rem;">
                        <?= date('H\h00', strtotime($event['date_debut'])) ?>
                        <?php if ($event['lieu']): ?>
                        • <?= htmlspecialchars($event['lieu']) ?>
                        <?php endif; ?>
                    </p>
                    <?php if ($event['description']): ?>
                    <p style="color: #4b5563; font-size: 0.95rem; margin-top: 0.5rem;">
                        <?= htmlspecialchars(substr($event['description'], 0, 150)) ?>...
                    </p>
                    <?php endif; ?>
                </div>
                <a href="/events.php?id=<?= $event['id'] ?>" class="btn btn-outline btn-sm">Détails</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Call to Action -->
<section class="cta" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4rem 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 1rem;">Prêt à inscrire votre enfant ?</h2>
        <p style="font-size: 1.125rem; margin-bottom: 2rem; opacity: 0.95;">
            Les inscriptions pour l'année scolaire <?= htmlspecialchars($settings['annee_scolaire_courante'] ?? '2024-2025') ?> sont ouvertes.
        </p>
        <a href="/enrollment.php" class="btn btn-lg" style="background-color: white; color: #667eea; font-weight: 600;">
            Commencer l'inscription
        </a>
    </div>
</section>

<?php
$content = ob_get_clean();
include __DIR__ . '/includes/header.php';
?>
