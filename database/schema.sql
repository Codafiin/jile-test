-- Base de données pour l'application de gestion scolaire primaire
-- Création de la base de données
CREATE DATABASE IF NOT EXISTS ecole_primaire CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecole_primaire;

-- Table des utilisateurs (authentification)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('parent', 'enseignant', 'directeur', 'administrateur', 'comptable') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des parents
CREATE TABLE IF NOT EXISTS parents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    telephone2 VARCHAR(20),
    adresse TEXT,
    code_postal VARCHAR(10),
    ville VARCHAR(100),
    profession VARCHAR(100),
    employeur VARCHAR(100),
    est_pere BOOLEAN DEFAULT FALSE,
    est_mere BOOLEAN DEFAULT FALSE,
    est_responsable_legal BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_nom (nom, prenom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des enseignants
CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    specialite VARCHAR(100),
    telephone VARCHAR(20),
    email_pro VARCHAR(255),
    date_embauche DATE,
    statut ENUM('actif', 'conge', 'part') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_nom (nom, prenom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des classes
CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL, -- Ex: CP-A, CE1-B, CM2-C
    niveau ENUM('CP', 'CE1', 'CE2', 'CM1', 'CM2') NOT NULL,
    annee_scolaire VARCHAR(9) NOT NULL, -- Ex: 2024-2025
    teacher_id INT,
    salle VARCHAR(50),
    capacite_max INT DEFAULT 30,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL,
    UNIQUE KEY unique_classe_annee (nom, annee_scolaire),
    INDEX idx_niveau (niveau),
    INDEX idx_annee (annee_scolaire)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des élèves
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ine VARCHAR(100) UNIQUE, -- Identifiant National Élève
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NOT NULL,
    lieu_naissance VARCHAR(100),
    sexe ENUM('M', 'F'),
    adresse TEXT,
    code_postal VARCHAR(10),
    ville VARCHAR(100),
    nationalite VARCHAR(50),
    photo VARCHAR(255),
    allergie TEXT,
    pai TEXT, -- Projet d'Accueil Individualisé
    regime_cantine ENUM('normal', 'vegetarien', 'sans_porc', 'sans_gluten', 'autre'),
    transport_scolaire BOOLEAN DEFAULT FALSE,
    classe_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE SET NULL,
    INDEX idx_nom (nom, prenom),
    INDEX idx_classe (classe_id),
    INDEX idx_actif (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table de liaison parents-élèves (plusieurs parents par élève)
CREATE TABLE IF NOT EXISTS parent_student (
    parent_id INT NOT NULL,
    student_id INT NOT NULL,
    relation ENUM('pere', 'mere', 'tuteur', 'autre') DEFAULT 'tuteur',
    autorisation_sortie BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (parent_id, student_id),
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_parent (parent_id),
    INDEX idx_student (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des inscriptions
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    annee_scolaire VARCHAR(9) NOT NULL,
    niveau_souhaite ENUM('CP', 'CE1', 'CE2', 'CM1', 'CM2') NOT NULL,
    statut ENUM('recu', 'en_cours', 'valide', 'refuse', 'liste_attente') DEFAULT 'recu',
    cantine BOOLEAN DEFAULT FALSE,
    garderie_matin BOOLEAN DEFAULT FALSE,
    garderie_soir BOOLEAN DEFAULT FALSE,
    activites_periscolaires TEXT, -- JSON ou liste séparée par virgules
    documents_complets BOOLEAN DEFAULT FALSE,
    commentaire_admin TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    validated_at TIMESTAMP NULL,
    validated_by INT, -- ID de l'administrateur
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (validated_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_statut (statut),
    INDEX idx_annee (annee_scolaire)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des documents justificatifs
CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    type_doc ENUM('certificat_naissance', 'livret_famille', 'justificatif_domicile', 
                   'carnet_vaccination', 'photo_identite', 'certificat_radiation', 'autre') NOT NULL,
    fichier_path VARCHAR(255) NOT NULL,
    fichier_nom_original VARCHAR(255),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    verified BOOLEAN DEFAULT FALSE,
    verified_at TIMESTAMP NULL,
    verified_by INT,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_enrollment (enrollment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des présences/absences
CREATE TABLE IF NOT EXISTS attendances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    matin ENUM('present', 'absent', 'retard') DEFAULT 'present',
    apres_midi ENUM('present', 'absent', 'retard') DEFAULT 'present',
    justifie BOOLEAN DEFAULT FALSE,
    motif TEXT,
    justifie_at TIMESTAMP NULL,
    justifie_by INT, -- ID du parent ou administrateur
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (justifie_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_student_date (student_id, date),
    INDEX idx_date (date),
    INDEX idx_student (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des matières
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL, -- Français, Mathématiques, etc.
    description TEXT,
    couleur VARCHAR(7), -- Pour l'affichage dans l'emploi du temps
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des notes/évaluations
CREATE TABLE IF NOT EXISTS grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    class_id INT NOT NULL,
    valeur DECIMAL(4,2) NOT NULL, -- Note sur 20
    coefficient DECIMAL(3,1) DEFAULT 1.0,
    type_eval ENUM('devoir', 'interrogation', 'oral', 'competence', 'autre'),
    commentaire TEXT,
    date_eval DATE NOT NULL,
    trimestre ENUM('T1', 'T2', 'T3') NOT NULL,
    annee_scolaire VARCHAR(9) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_trimestre (trimestre, annee_scolaire)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des compétences (pour évaluation par compétences)
CREATE TABLE IF NOT EXISTS competencies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    domaine VARCHAR(100), -- Langage oral, Lecture, Écriture, etc.
    niveau ENUM('CP', 'CE1', 'CE2', 'CM1', 'CM2'),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des évaluations de compétences
CREATE TABLE IF NOT EXISTS student_competencies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    competency_id INT NOT NULL,
    teacher_id INT NOT NULL,
    niveau_acquisition ENUM('non_acquis', 'en_cours', 'acquis', 'depasse') NOT NULL,
    date_eval DATE NOT NULL,
    commentaire TEXT,
    trimestre ENUM('T1', 'T2', 'T3') NOT NULL,
    annee_scolaire VARCHAR(9) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (competency_id) REFERENCES competencies(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_trimestre (trimestre, annee_scolaire)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des emplois du temps
CREATE TABLE IF NOT EXISTS schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NOT NULL,
    teacher_id INT,
    subject_id INT,
    jour_semaine ENUM('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi') NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    salle VARCHAR(50),
    type_activite ENUM('cours', 'recreation', 'cantine', 'activite_periscolaire') DEFAULT 'cours',
    annee_scolaire VARCHAR(9) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
    INDEX idx_class (class_id),
    INDEX idx_jour (jour_semaine)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des paiements
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    parent_id INT,
    amount DECIMAL(10,2) NOT NULL,
    type_paiement ENUM('scolarite', 'cantine', 'garderie', 'activite', 'sortie', 'autre') NOT NULL,
    statut ENUM('en_attente', 'paye', 'partiel', 'rembourse') DEFAULT 'en_attente',
    echeance DATE,
    date_paiement DATE,
    moyen_paiement ENUM('espece', 'cheque', 'virement', 'cb', 'prelevement'),
    reference_transaction VARCHAR(100),
    facture_path VARCHAR(255),
    recu_path VARCHAR(255),
    commentaire TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE SET NULL,
    INDEX idx_student (student_id),
    INDEX idx_statut (statut),
    INDEX idx_echeance (echeance)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des factures
CREATE TABLE IF NOT EXISTS invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    parent_id INT,
    numero_facture VARCHAR(50) UNIQUE NOT NULL,
    montant_total DECIMAL(10,2) NOT NULL,
    montant_paye DECIMAL(10,2) DEFAULT 0.00,
    reste_a_payer DECIMAL(10,2),
    type_facture ENUM('scolarite', 'cantine', 'garderie', 'activite', 'multiple') NOT NULL,
    periode_debut DATE,
    periode_fin DATE,
    echeance DATE,
    statut ENUM('envoyee', 'partielle', 'payee', 'retard', 'annulee') DEFAULT 'envoyee',
    fichier_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sent_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE SET NULL,
    INDEX idx_statut (statut),
    INDEX idx_echeance (echeance)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des notifications
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type_notification ENUM('absence', 'retard', 'paiement', 'evenement', 'message', 'general') NOT NULL,
    titre VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    priority ENUM('low', 'normal', 'high', 'urgent') DEFAULT 'normal',
    canal_envoi ENUM('app', 'email', 'sms', 'push') DEFAULT 'app',
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_lecture TIMESTAMP NULL,
    lien_url VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des messages (messagerie interne)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expediteur_id INT NOT NULL,
    destinataire_id INT NOT NULL,
    sujet VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_lecture TIMESTAMP NULL,
    piece_jointe VARCHAR(255),
    FOREIGN KEY (expediteur_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destinataire_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_destinataire (destinataire_id),
    INDEX idx_expediteur (expediteur_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des événements
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME,
    type_event ENUM('reunion', 'sortie', 'spectacle', 'fete', 'vacances', 'autre') NOT NULL,
    public_cible ENUM('tous', 'parents', 'enseignants', 'eleves', 'classe_specifique'),
    classe_id INT,
    lieu VARCHAR(200),
    fichier_joint VARCHAR(255),
    is_published BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_date (date_debut),
    INDEX idx_publie (is_published)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des actualités (pour le site public)
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    contenu TEXT NOT NULL,
    resume TEXT,
    image VARCHAR(255),
    auteur_id INT,
    is_published BOOLEAN DEFAULT FALSE,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    vues INT DEFAULT 0,
    FOREIGN KEY (auteur_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_publie (is_published),
    INDEX idx_date (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des paramètres de l'école
CREATE TABLE IF NOT EXISTS school_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cle_param VARCHAR(100) UNIQUE NOT NULL,
    valeur TEXT,
    type_param ENUM('texte', 'nombre', 'bool', 'json') DEFAULT 'texte',
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion des paramètres par défaut
INSERT INTO school_settings (cle_param, valeur, type_param, description) VALUES
('nom_ecole', 'École Primaire Moderne', 'texte', 'Nom de l''établissement'),
('adresse_ecole', '123 Rue de l''Éducation', 'texte', 'Adresse postale'),
('telephone_ecole', '01 23 45 67 89', 'texte', 'Numéro de téléphone principal'),
('email_ecole', 'contact@ecole-primaire.fr', 'texte', 'Email de contact général'),
('annee_scolaire_courante', '2024-2025', 'texte', 'Année scolaire en cours'),
('tarif_scolarite_annuel', '500', 'nombre', 'Tarif annuel de scolarité en euros'),
('tarif_repas_cantine', '3.50', 'nombre', 'Tarif d''un repas à la cantine'),
('tarif_garderie_heure', '2.00', 'nombre', 'Tarif horaire de garderie'),
('capacite_max_par_classe', '30', 'nombre', 'Nombre maximum d''élèves par classe');

-- Insertion des matières par défaut
INSERT INTO subjects (nom, description, couleur) VALUES
('Français', 'Lecture, écriture, grammaire, conjugaison, orthographe', '#3498db'),
('Mathématiques', 'Calcul, géométrie, résolution de problèmes', '#e74c3c'),
('Histoire-Géographie', 'Découverte du monde, histoire, géographie', '#f39c12'),
('Sciences', 'Sciences expérimentales, technologie', '#2ecc71'),
('Anglais', 'Langue vivante étrangère', '#9b59b6'),
('Arts Visuels', 'Dessin, peinture, sculpture', '#e91e63'),
('Éducation Musicale', 'Chant, écoute musicale, rythmique', '#00bcd4'),
('EPS', 'Éducation Physique et Sportive', '#ff5722');

-- Insertion d'un utilisateur administrateur par défaut (mot de passe: admin123)
INSERT INTO users (email, password_hash, role) VALUES
('admin@ecole.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrateur');

-- Insertion d'exemple de classe
INSERT INTO classes (nom, niveau, annee_scolaire, capacite_max) VALUES
('CP-A', 'CP', '2024-2025', 25),
('CE1-A', 'CE1', '2024-2025', 25),
('CE2-A', 'CE2', '2024-2025', 25),
('CM1-A', 'CM1', '2024-2025', 25),
('CM2-A', 'CM2', '2024-2025', 25);
