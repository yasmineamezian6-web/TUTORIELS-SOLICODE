<?php

// Connexion à la base de données
require_once 'db.php';

// Préparer et exécuter la requête pour récupérer les articles
$sql = "
    SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
    FROM articles a
    JOIN categories c ON a.categorie_id = c.id
    ORDER BY a.date_creation DESC
    LIMIT 6
";

$stmt = $pdo->query($sql);

// Récupérer tous les articles
$articles = $stmt->fetchAll();

// Récupérer toutes les catégories
$stmtCategories = $pdo->query(
    "SELECT * FROM categories ORDER BY libelle ASC"
);

$categories = $stmtCategories->fetchAll();

?>