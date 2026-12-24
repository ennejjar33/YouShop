CREATE DATABASE IF NOT EXISTS YouShop;
USE YouShop;
CREATE Table if NOT EXISTS catigories (
    id INT PRIMARY KEY AUTO_INCREMENT ,
    nom VARCHAR(250) NOT NULL
);

CREATE Table if NOT EXISTS tags (
    id int PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(250) NOT NULL
);

CREATE TABLE IF NOT EXISTS produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(250) NOT NULL UNIQUE,
    description VARCHAR(1000) NOT NULL,
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    img VARCHAR(255),
    catigorie_id INT NOT NULL,
    FOREIGN KEY (catigorie_id) REFERENCES catigories(id)
);

CREATE TABLE IF NOT EXISTS associers (  
    produit_id INT NOT NULL,
    FOREIGN key (produit_id) REFERENCES produits(id),
    tag_id INT NOT NULL,
    FOREIGN KEY (tag_id) REFERENCES tags(id)
);
ALTER TABLE associers ADD id INT PRIMARY KEY AUTO_INCREMENT;    

ALTER TABLE catigories MODIFY nom VARCHAR(250) NOT NULL UNIQUE;
ALTER TABLE tags MODIFY nom VARCHAR(250) NOT NULL UNIQUE;


INSERT catigories (nom)
VALUES ('Informatique'), ('Téléphonie'), ('Électroménager'), ('Mode Homme'), ('Mode Femme'), ('Chaussures'),
 ('Beauté et Santé'), ('Maison et Décoration'), ('Sport et Loisirs'), ('Livres et Papeterie');


INSERT produits (nom, description, prix, stock, img, catigorie_id)
VALUES
('PC Portable HP 15', 'Ordinateur portable 15 pouces, 8 Go de RAM, SSD 256 Go', 4999.00, 12, 'images/pc-hp.jpg', 1),
('Smartphone Samsung Galaxy A15', 'Écran 6,5 pouces, 128 Go de stockage', 1899.00, 25, 'images/galaxy-a15.jpg', 2),
('Cafetière électrique Moulinex', 'Cafetière filtre d''une capacité de 1,25 L', 349.00, 18, 'images/cafetiere.jpg', 3),
('Chemise homme en coton', 'Chemise à manches longues, coupe droite', 179.00, 40, 'images/chemise.jpg', 4),
('Robe d''été femme', 'Robe légère à motifs fleuris', 229.00, 30, 'images/robe.jpg', 5),
('Baskets de sport', 'Chaussures légères et confortables pour tous les jours', 399.00, 22, 'images/baskets.jpg', 6),
('Parfum floral 50 ml', 'Eau de parfum aux notes florales', 259.00, 15, 'images/parfum.jpg', 7),
('Lampe de bureau LED', 'Lampe avec intensité réglable', 149.00, 35, 'images/lampe.jpg', 8),
('Tapis de yoga', 'Tapis antidérapant de 6 mm d''épaisseur', 119.00, 50, 'images/tapis-yoga.jpg', 9),
('Cahier A4 200 pages', 'Cahier à grands carreaux avec couverture rigide', 25.00, 100, 'images/cahier.jpg', 10);


INSERT INTO tags (nom) VALUES
('Nouveau'), ('Promotion'), ('Meilleure vente'), ('Électronique'), ('Vêtements'),
('Femme'), ('Homme'), ('Maison'), ('Sport'), ('Petit prix');


