Reponse "Symfony · make:crud et les relations"

Exercise 2 - Générer le CRUD 
2.3 Différences entre CritiqueController et FilmController

1. La route
* CritiqueController : 
- #[Route('/critique')] est écrit au-dessus de la classe
- on peut changer le début de toutes les adresses à un seul endroit

* FilmController : 
- /films est répété sur chaque route.

2. Les méthodes : 
* CritiqueController : 
- chaque route précise ses méthodes (GET, POST)
* FilmController : 
- les routes ne précisent aucune méthode.


Exercise 3
3.1 Pourquoi est-ce nécessaire de vider la table "critique" dans phpMyAdmin ?

- c'est necessaire parce que on doit relier les critiques a chaque film


Exercise 6 - Supprimer un film critiqué
6.1 Supprimez un film qui a des critiques. Que se passe-t-il ? Copiez le message d’erreur dans
NOTES.md et expliquez-le en une phrase.

-J'ai voulu supprimer un film qui a une critique, mais une message d'erreur apparaît, voir ci-dessous :

" An exception occurred while executing a query: SQLSTATE[23000]: Integrity constraint violation: 1451 Cannot delete or update a parent row: a foreign key constraint fails (`cineclub`.`critique`, CONSTRAINT `FK_1F950324567F5183` FOREIGN KEY (`film_id`) REFERENCES `film` (`id`))".

* Ce message d'erreur apparaît parce qu'on ne peut pas supprimer un film qui a des critiques. Dans phpMyAdmin, dans la table "critique", la colonne "film_id" est une clé étrangère obligatoire.

6.3 Dans NOTES.md : pourquoi CASCADE ici, alors qu’on choisirait plutôt SET NULL pour une soiréedont le film est supprimé ?

* CASCADE signifie que lorque'on supprime un élément on supprime aussi ce qui lui est rattaché.

J'ai utlise "CASCADE" pour la relation "film-critiuque', parce qu'une critique ne peut pas exister sans le film.
J'ai utlise "SET NULL" pour la relation "film-soirée", parce qu'une soirée peut exister sans film






### Symfony · Inscription, connexion et droits

2.  L’inscription

2.1 Le champ "plainPassword" a l’option "'mapped' => false" parce qu’il n’est relié à aucune propriété de l’entité "User".
Ce champ est affiché dans le formulaire, mais sa valeur ne va pas automatiquement dans "User".


3. Connexion et menu

3.6 Ouvrez la barre de debug quand vous êtes connecté, puis l’onglet Security du profiler : quels
rôles avez-vous ?

* Le rôle est "ROLE_USER".


4. Protéger CinéClub
4.6 Testez avec trois profils et notez les résultats dans NOTES.md : visiteur non connecté,
membre, admin. Pour chacun, essayez d’ouvrir à la main l’URL d’ajout et celle de suppression
d’un film.

* Avec visiteur non connecté :
- je n'ai pas réussi à ouvrir les URL pour ajouter ou supprimer un film, pour cela je dois me connecter

* Avec l'admin :
- j'ai réussi à ouvrir l'URL d'ajout et celle de suppression

* Avec membre
- j'ai réussi à ouvrir l'URL d'ajout 
- URL de suppresion d'un film j'ai eu l'erreur 403 avec le message : "Access Denied. The user doesn't have ROLE_ADMIN"
