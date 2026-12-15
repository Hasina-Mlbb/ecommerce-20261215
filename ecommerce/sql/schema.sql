-- sql/schema.sql : création des tables et données de test (étapes 1 à 4)
-- Création de la base : sqlite3 data/shop.db < sql/schema.sql
PRAGMA foreign_keys = ON;
 
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;
 
CREATE TABLE categorie (
  id  INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL
);
 
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');
 
CREATE TABLE produit (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  nom          TEXT NOT NULL,
  prix         REAL NOT NULL,
  description  TEXT,
  note         INTEGER NOT NULL DEFAULT 3 CHECK (note BETWEEN 1 AND 5),
  photo        TEXT,                       
  categorie_id INTEGER NOT NULL REFERENCES categorie(id)
);
 
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
  ('Classic Spring',   120, 'Veste légère pour le printemps.', 5, 'men-01.jpg',   1),
  ('Air Force 1 X',     90, 'Baskets confortables.',           4, 'men-02.jpg',   1),
  ('Love Nana ''20',    75, 'Pull en coton.',                  3, 'men-03.jpg',   1),
  ('New Green Jacket',  75, 'Veste verte élégante.',           5, 'women-01.jpg', 2),
  ('Robe d''été',       60, 'Robe fluide.',                    4, 'women-02.jpg', 2),
  ('Sac à main',       110, 'Sac en cuir.',                    4, 'women-03.jpg', 2),
  ('T-shirt Kid',       25, 'T-shirt coloré.',                 3, 'kid-01.jpg',   3),
  ('Short Kid',         30, 'Short confortable.',              4, 'kid-02.jpg',   3),
  ('Casquette Kid',     15, 'Casquette réglable.',             5, 'kid-03.jpg',   3);
 