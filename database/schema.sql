
CREATE DATABASE IF NOT EXISTS veillehub;
USE veillehub;

CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(250) NOT NULL,
    categorie ENUM('front', 'back', 'bdd', 'outils', 'soft_skills') NOT NULL,
    difficulte TINYINT NOT NULL CHECK (difficulte IN (1, 2, 3)),
    description TEXT NULL,
    date_creation DATE NOT NULL DEFAULT (CURRENT_DATE),
    formateur_id INT NOT NULL,
    FOREIGN KEY (formateur_id)REFERENCES formateurs(id)
    ON DELETE RESTRICT
);

CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    classe VARCHAR(50) NOT NULL DEFAULT 'A1'
);

CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note DECIMAL(4,2) NULL CHECK (note BETWEEN 0 AND 20),
    feedback TEXT NULL,
    UNIQUE (apprenant_id, sujet_id),
    FOREIGN KEY (apprenant_id)REFERENCES apprenants(id)
    ON DELETE CASCADE,
    FOREIGN KEY (sujet_id)REFERENCES sujets(id)
    ON DELETE RESTRICT
);


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    formateur_id INT UNIQUE NOT NULL,
    password VARCHAR(250) NOT NULL,
    Foreign Key (formateur_id) REFERENCES formateurs(id)
    ON DELETE CASCADE
);


INSERT INTO formateurs (nom, prenom, email) VALUES
('Hakkache', 'Hamza', 'hamza@gmail.com'),
('Alaoui', 'Youssef', 'youssef@gmail.com'),
('Bennani', 'Sara', 'sara@gmail.com');

INSERT INTO sujets (titre, categorie, difficulte, description, formateur_id) VALUES
('Introduction HTML et CSS', 'front', 1, 'Les bases du HTML et CSS', 1),
('JavaScript DOM', 'front', 2, 'Manipulation du DOM avec JavaScript', 1),
('React Fundamentals', 'front', 3, 'Introduction au framework React', 2),
('PHP Procedural', 'back', 2, 'Les bases du PHP', 2),
('API REST avec PHP', 'back', 3, 'Creation des API REST', 2),
('Introduction MySQL', 'bdd', 1, 'Les bases des bases de donnees', 3),
('SQL Joins', 'bdd', 2, 'Les jointures SQL', 3),
('Docker Fundamentals', 'outils', 2, 'Introduction a Docker', 1),
('Git et GitHub', 'outils', 1, 'Gestion de versions avec Git', 3),
('Cybersecurity Basics', 'soft_skills', 3, 'Sensibilisation a la cybersecurite', 2);

INSERT INTO apprenants (nom, prenom, email, classe) VALUES
('Amrani', 'Omar', 'omar@gmail.com', 'A1'),
('Bennani', 'Yassine', 'yassine@gmail.com', 'A1'),
('Karimi', 'Salma', 'salma@gmail.com', 'A1'),
('Idrissi', 'Mehdi', 'mehdi@gmail.com', 'A2'),
('Fassi', 'Nour', 'nour@gmail.com', 'A1'),
('Tazi', 'Adam', 'adam@gmail.com', 'A2'),
('Lahlou', 'Imane', 'imane@gmail.com', 'A1'),
('Saidi', 'Anas', 'anas@gmail.com', 'A1'),
('Rami', 'Aya', 'aya@gmail.com', 'A2'),
('Chraibi', 'Bilal', 'bilal@gmail.com', 'A1'),
('Mansouri', 'Lina', 'lina@gmail.com', 'A2'),
('Ziani', 'Reda', 'reda@gmail.com', 'A1');

INSERT INTO presentations
(apprenant_id, sujet_id, date_presentation, note, feedback)
VALUES
(1, 1, '2026-12-15', 16.50, 'Bon travail'),
(2, 1, '2026-12-16', 14.00, 'Bonne presentation'),
(3, 2, '2026-12-16', 18.00, 'Tres bon travail'),
(4, 2, '2026-12-17', 15.50, 'Bon niveau'),
(5, 3, '2026-12-17', 17.00, 'Excellent'),
(6, 4, '2026-12-18', 13.50, 'Peut mieux faire'),
(7, 4, '2026-12-18', 16.00, 'Bon travail'),
(8, 5, '2026-12-19', 19.00, 'Excellent travail'),
(9, 6, '2026-12-19', 12.00, 'Doit approfondir'),
(10, 6, '2026-12-20', 15.00, 'Bon travail'),
(1, 7, '2026-12-20', NULL, NULL),
(2, 8, '2026-12-21', NULL, NULL),
(3, 9, '2026-12-21', NULL, NULL),
(4, 1, '2026-12-22', 17.50, 'Tres bien'),
(5, 2, '2026-12-22', 16.00, 'Bonne progression');
