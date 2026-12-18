<?php
// Configuration PDO (Niveau N1)
$host = '127.0.0.1';
$dbname = 'blog_n1';
$username = 'root';
$password = 'YAMANI/Amani@123459876'; // Mot de passe root défini lors de l'installation de MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Configurer PDO pour lever des exceptions en cas d'erreur
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configurer PDO pour renvoyer les résultats sous forme de tableau associatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

$sql = "
    SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
    FROM articles a
    JOIN categories c ON a.categorie_id = c.id
    ORDER BY a.date_creation DESC
    LIMIT 6
";
$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll();

// C'EST POUR EXTRAIRE TOUT LES CATEGORIES PAR ORDRE ALPHABETIQUE
$stmtCategories = $pdo->query("SELECT * FROM categories ORDER BY libelle ASC");
$categories = $stmtCategories->fetchAll();

//Pour vérifier que les données sont bien présentes en mémoire. en ajout une ligne de diagnostic 
var_dump($articles);
?>