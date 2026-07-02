
CREATE DATABASE IF NOT EXISTS bibliotheque_municipale
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bibliotheque_municipale;

CREATE TABLE IF NOT EXISTS livres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  auteur VARCHAR(100) NOT NULL,
  description TEXT NULL,
  maison_edition VARCHAR(100) NOT NULL,
  nombre_exemplaire INT NOT NULL DEFAULT 0,
  CONSTRAINT chk_stock_non_negatif CHECK (nombre_exemplaire >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS lecteurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  CONSTRAINT uq_lecteur_email UNIQUE (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------------------------
-- Table : liste_lecture (table de liaison / emprunts en cours)
-- -------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS liste_lecture (
  id_livre INT NOT NULL,
  id_lecteur INT NOT NULL,
  date_emprunt DATE NOT NULL,
  date_retour DATE NOT NULL,
  PRIMARY KEY (id_livre, id_lecteur),
  CONSTRAINT fk_liste_livre FOREIGN KEY (id_livre)
    REFERENCES livres(id) ON DELETE CASCADE,
  CONSTRAINT fk_liste_lecteur FOREIGN KEY (id_lecteur)
    REFERENCES lecteurs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire) VALUES
('Les Misérables', 'Victor Hugo', 'Un chef-d''oeuvre décrivant les luttes sociales du XIXe siècle à travers la vie de Jean Valjean.', 'Albert Lacroix', 5),
('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un conte philosophique poétique racontant l''histoire d''un aviateur égaré dans le désert.', 'Gallimard', 8),
('L''Étranger', 'Albert Camus', 'Un roman majeur sur l''absurdité de la condition humaine.', 'Gallimard', 3),
('1984', 'George Orwell', 'Un roman d''anticipation dystopique décrivant un État totalitaire.', 'Seuil', 4),
('Cyrano de Bergerac', 'Edmond Rostand', 'Une pièce de théâtre tragico-comique.', 'Charpentier', 2),
('La Promesse de l''Aube', 'Romain Gary', 'Une autobiographie romancée sur l''amour d''une mère pour son fils.', 'Gallimard', 6);

INSERT INTO lecteurs (nom, prenom, email) VALUES
('Landry', 'Waibo', 'landry.waibo@email.com'),
('qudousse', 'mousse', 'qudoussemousse@email.com'),
('Martin', 'Yassine', 'yassine.martin@outlook.com'),
('Aloui', 'Rania', 'rania.aloui@esprit.tn');

INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) VALUES
(1, 1, '2026-06-25', '2026-07-10'),
(3, 2, '2026-06-28', '2026-07-12');
