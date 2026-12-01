Découpage du travail – Sprint S5
1. Mission globale

Créer une page PHP modulaire qui charge une liste de 3 articles stockée dans un tableau PHP et les affiche dynamiquement sur la page d'accueil du Blog.

2. Plan des sous-tâches
Étape	Action	Fichier cible	Condition de validation
1	Déclarer un tableau PHP contenant 3 articles avec leurs titres et résumés.	data/articles.php	Le fichier contient un tableau $articles avec 3 entrées valides.
2	Créer une fonction PHP qui reçoit un article en paramètre et retourne son HTML formaté.	includes/functions.php	La fonction reçoit un article et renvoie un code HTML propre.
3	Inclure le fichier des données et utiliser une boucle foreach pour afficher les articles.	index.php	La boucle parcourt les 3 articles sans erreur de syntaxe PHP.
4	Tester l'affichage de la page d'accueil dans le navigateur et vérifier le résultat.	Navigateur Web	Les 3 articles apparaissent correctement avec leur titre et leur résumé, sans erreur PHP.
3. Ordre et dépendances

Les sous-tâches sont organisées dans un ordre chronologique :

Les données doivent être créées avant leur utilisation.
La fonction de formatage doit être disponible avant l'affichage.
La page d'accueil utilise les données et la fonction pour afficher les articles.
Une vérification finale permet de confirmer que tout fonctionne correctement.
4. Vérification finale

La dernière étape est consacrée à la recette visuelle et technique.

Le résultat est validé lorsque les 3 articles sont visibles dans le navigateur, avec leurs titres et résumés, et qu'aucune erreur PHP n'apparaît.

Conclusion : Le travail est découpé en 4 sous-tâches indépendantes, ordonnées selon leurs dépendances et possédant chacune un critère de validation vérifiable.
