-- Évolution de la base campus_activites (schéma validé le 14/12/2026)
-- À importer APRÈS sql/01_activite.sql, une seule fois.

USE campus_activites;

-- 1. Les nouvelles tables simples
CREATE TABLE IF NOT EXISTS categorie (
    id_categorie INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS compte (
    id_compte INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- 2. Une catégorie et un organisateur par défaut pour les 4 activités existantes
--    (le compte de démonstration n'a pas de vrai mot de passe : personne ne peut s'y connecter)
INSERT INTO categorie (id_categorie, nom) VALUES (1, 'Général');
INSERT INTO compte (id_compte, nom, prenom, email, mot_de_passe)
VALUES (1, 'Campus', 'Organisateur', 'organisateur@campus.test', 'compte-de-demonstration');

-- Les 3 nouvelles colonnes de activite (les activités existantes sont rattachées à la catégorie 1 et au compte 1)
ALTER TABLE activite
    ADD COLUMN etat VARCHAR(20) NOT NULL DEFAULT 'ouverte',
    ADD COLUMN ref_categorie INT UNSIGNED NOT NULL DEFAULT 1,
    ADD COLUMN ref_compte INT UNSIGNED NOT NULL DEFAULT 1,
    ADD CONSTRAINT fk_activite_categorie FOREIGN KEY (ref_categorie) REFERENCES categorie(id_categorie),
    ADD CONSTRAINT fk_activite_compte FOREIGN KEY (ref_compte) REFERENCES compte(id_compte);

-- Les prochaines activités devront choisir leur catégorie et leur organisateur
ALTER TABLE activite
    ALTER COLUMN ref_categorie DROP DEFAULT,
    ALTER COLUMN ref_compte DROP DEFAULT;

-- 3. Les inscriptions (un compte ne peut s'inscrire qu'une fois à une activité)
CREATE TABLE IF NOT EXISTS inscription (
    id_inscription INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ref_compte INT UNSIGNED NOT NULL,
    ref_activite INT UNSIGNED NOT NULL,
    CONSTRAINT fk_inscription_compte FOREIGN KEY (ref_compte) REFERENCES compte(id_compte),
    CONSTRAINT fk_inscription_activite FOREIGN KEY (ref_activite) REFERENCES activite(id),
    CONSTRAINT uq_inscription UNIQUE (ref_compte, ref_activite)
) ENGINE=InnoDB;
