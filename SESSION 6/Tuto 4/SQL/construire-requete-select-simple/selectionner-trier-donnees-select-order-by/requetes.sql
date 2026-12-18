-- Requêtes SQL : Sélection simple, projection, tri et limitation
-- Projet : Blog Personnel N1

USE blog_n1;

-- 1. Sélection de toutes Les  colonnes 
SELECT * FROM articles;

--2. Projection de colonnes ciblées
SELECT id, titre, date_creation, image, categorie_id FROM articles;

--2. Sélection avec tri chronologie décroissant et limite
SELECT id, titre, date_creation, image, categorie_id FROM articles
ORDER BY date_creation DESC LIMIT 6;
