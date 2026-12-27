CREATE DATABASE IF NOT EXISTS techmarket_db


CREATE TABLE produits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    ancien_prix DECIMAL(10,2) DEFAULT NULL,
    badge VARCHAR(50) DEFAULT NULL,
    badge_type ENUM('new','sale') DEFAULT NULL,
    image_url VARCHAR(255) NOT NULL,
    categorie ENUM('composant','ecran','smartphone','gaming','mobilite') NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE utilisateurs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    role ENUM('client','admin') DEFAULT 'client',
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE newsletter (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) UNIQUE NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE commandes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    montant_total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente','payee','expediee','livree','annulee') DEFAULT 'en_attente',
    adresse_facturation TEXT NOT NULL,
    adresse_livraison TEXT NOT NULL,
    mode_paiement VARCHAR(50) DEFAULT 'carte bancaire',
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE commande_produits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    commande_id INT UNSIGNED NOT NULL,
    produit_id INT UNSIGNED NOT NULL,
    quantite INT UNSIGNED NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id)
);

INSERT INTO utilisateurs (email, mot_de_passe, nom) VALUES
('test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Utilisateur Test');

INSERT INTO produits (nom, description, prix, ancien_prix, badge, badge_type, image_url, categorie, stock) VALUES
('RTX 4080 Super OC', 'Carte graphique 16 Go GDDR6X', 1299.00, NULL, 'Nouveau', 'new', 'https://picsum.photos/id/20/300/200', 'composant', 15),
('Écran Odyssey G9', '49" incurvé 240Hz QLED', 1099.00, 1499.00, '-20%', 'sale', 'https://picsum.photos/id/96/300/200', 'ecran', 8),
('iPhone 15 Pro Max', 'Puce A17 Pro, titane', 1399.00, NULL, 'Nouveau', 'new', 'https://picsum.photos/id/0/300/200', 'smartphone', 12),
('Clavier Gamer K5', 'Mécanique RGB', 89.00, 119.00, '-25%', 'sale', 'https://picsum.photos/id/13/300/200', 'gaming', 30),
('Ryzen 9 7950X3D', '16 cœurs / 32 threads', 649.00, NULL, 'Nouveau', 'new', 'https://picsum.photos/id/26/300/200', 'composant', 10),
('Galaxy S24 Ultra', 'IA intégrée, 200MP', 1199.00, 1399.00, '-15%', 'sale', 'https://picsum.photos/id/15/300/200', 'smartphone', 7);