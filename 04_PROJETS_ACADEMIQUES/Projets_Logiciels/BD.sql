CREATE DATABASE IF NOT EXISTS bibliothequedb
CHARACTER SET utf8 COLLATE utf8_general_ci;

USE bibliothequedb;

CREATE TABLE IF NOT EXISTS livres (
    IdLivre INT PRIMARY KEY AUTO_INCREMENT,
    Titre VARCHAR(100) NOT NULL,
    Auteur VARCHAR(100) NOT NULL,
    AnneePublication INT NOT NULL,
    Genre VARCHAR(50) NOT NULL,
    ISBN VARCHAR(20) UNIQUE,
    Quantite INT NOT NULL DEFAULT 1
);

SELECT * FROM livres;
INSERT INTO livres (Titre, Auteur, AnneePublication, Genre, ISBN, Quantite) VALUES('Le Petit Prince', 'Antoine de Saint-Exupéry', 1943, 'Contes', '978-2-07-040850-4', 5),
('1984', 'George Orwell', 1949, 'Science-fiction', '978-0-452-28423-4', 7),
('Les Misérables', 'Victor Hugo', 1862, 'Romantique', '978-2-01-323971-0', 2),
('L''Étranger', 'Albert Camus', 1942, 'Roman', '978-2-07-030002-4', 4),
('Le Meilleur des Mondes', 'Aldous Huxley', 1932, 'Science-fiction', '978-2-07-036002-8', 3);