-- Table pour les Gestionnaires (Managers)
CREATE TABLE gestionnaires (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL, 
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table pour les Ouvriers (Workers)
CREATE TABLE ouvriers (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    gestionnaire_id INT(11), 
    date_embauche DATE,
    FOREIGN KEY (gestionnaire_id) REFERENCES gestionnaires(id) ON DELETE SET NULL
);

-- Table pour les Tâches (Tasks)
CREATE TABLE taches (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_due DATE,
    statut ENUM('En attente', 'En cours', 'Terminée', 'Annulée') DEFAULT 'En attente',
    priorite ENUM('Basse', 'Moyenne', 'Haute', 'Critique') DEFAULT 'Moyenne',
    gestionnaire_id INT(11) NOT NULL, 
    ouvrier_id INT(11), 
    FOREIGN KEY (gestionnaire_id) REFERENCES gestionnaires(id) ON DELETE CASCADE,
    FOREIGN KEY (ouvrier_id) REFERENCES ouvriers(id) ON DELETE SET NULL
);