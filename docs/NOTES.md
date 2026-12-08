Les deux champs "synopsis" et "duree" sont NUullable parce sont vides et on peut ajouter. Nous sommes pas oublige de ajopute des synopsos et duree pour chaque film.





 Mission 6
 6.1 Si la base est vide un message d'erreur apparatre
![alt text](image.png)
Pour le tester j'ai vidé la table "Film" dans phpMyAdmin avce DELETE FROM% film, et apres j'ai recharger les film avec ma commande "php bin/console doctrine:fixtures:load"

6.2 Si la base contient les 12 films, dès que on appuie plusieurs fois sur le menu "Un film au haserd", la liste change avec les films qui sint deja dans la liste.

6.3 Pourqoui la route /films/hasard ne rentre en conflit avec /films/{id}?

- {id} n'accepte que des nombres, grace à contrainte requirements ['id' => '\d+'] et /films/hasard n'est pas un nombre
- j'ai declare la route /films/hasard avant la route /films{id} dans le controleur; et Symfonie utilise ma premiere route qui corespond.