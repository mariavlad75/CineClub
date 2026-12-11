# 1. Création dossier CineClub

1.1. Avec la commande "symfony new cineclub --webapp" j'ai creer le folder cineclub dans VSCode
Ensuite j'ai creer  trois controlleurs, avec son template Twig avec la commande "php bin/console make:controller ..."

1.2. - HomeController.php
   - templates/home/index.html.twig

1.3. - CineController.php qui contient les variables :club('CinéClub) et slogan('Les meilleurs films vous attendent!')
   - templates/cine/index.html.twig  

1.4. - FilmController.php, qui contient la liste de 6 films (id, titre, année, réalisateur, genre, note)
   - templates/films/index.html.twig

   - J'ai crer un autre fichier twig nommée templates/film/show.html.twig qui affiche les informations detaillées de chaque film

   - J'ai lancé le serveur avec la commande " symfony serve -d"

   ## 2. Configurer la base de données

   2.1. J'ai creer un fichier nommée .env.local qui contient les réglages personnels et il n'est pas commité sur Git avec cette ligne  

   DATABASE_URL="mysql://root:@127.0.0.1:3306/cineclub?serverVersion=8.0.30&charset=utf8mb4"

   ### 3. Créer la base de données

   3.1. Avec la commande bin/console doctrine:database:create j'ai creer la base cineclub sur PHPMyAdmin

   3.2. Problèmes recontres et solutions:

     1. Problème : 
    -  La base cineclub n'apparatre pas dans PHPMyAdmin, j'ai eu ce message d'erreur (Could not create database "app" for connection named default An exception occurred in the driver: could not find driver).
    1. Solutions : 
    - J'ai verifié ce que Symfony lit avec la commande "php bin/console debug:dotenv"
    - J'ai constaté que la valeur qui se trouve dans .env.local n'est pas trouvé. 
   -  La DATABASE_URL trouvée est celle de .env qui affiche DATABASE_URL   postgresql://app... et qui a ete creer par default. J'ai enregistré le fichier .env.local, qui n'avait pas été sauvegardé. C'est pour cette raison que la DATABASE_URL de .env.local n'a pas trouvée.


   2. Probleme :
   - J'ai eu toujours le message d'erreur (Could not create database "app" for connection named default An exception occurred in the driver: could not find driver).
   2. Solutions :
   - J'ai vérifie quel PHP utlilise le terminal (il faut utilise cel de Laragon, pas celui de Scoop) avec les commanndes :
   * where.exe php - cherche ou se trouve le program php sur l'ordinateur et affiche le chemin
   * php -v - affiche la version de PHP
   * php --ini - affiche le fichier de configuration que ce PHP lit


    3. Problème :
   - J'ai cherche que pdo_mysql est bien dans la liste avec la commande 
     "php -m | findstr /i mysql"
   - J'ai constaté que  le terminalm n'utlise pas le PHP de Laragon, mais celui de Scoop
     3. Solutions :
   Dans le terminal j'ai lancé la commande : 
   "$env:Path = "C:\laragon\bin\php\php-8.6.0-Win32-vs18-x64;" + $env:Path",
   puis verifié encore avec les deux commandes :
   "php -v"
   "php -m | findstr /i mysql"


    3.3 Résultat :
    La base a bien ete creer dans la base de donné PHPMy Admin, avec la commande :
    "php bin/console doctrine:database:create"

    #### 4. Creer les tables (entités et migration)
    - J'ai verifier si la table film existe dans la base avec la commande :
    "php bin/console doctrine:migrations:status", mais la base est vide.

    - Avec la commande "php bin/console make:entity Film", j'ai creer deux fichiers scr/Entity/Film.php (la descriptiopn de la table) et scr/Repository/FilmRepository.php (qui c'etait creer automatiquement)
    - Le terminal demande ensuite les champs de la table (champ, type, précision)
    - Le champ id n'est pas créer, Symfony l'ajoute par default

    - Avec la commande "php bin/console make:migration" j'ai génére la migration, puis avec la commande :
    "php bin/console doctrine:migrations:migrate" j'ai creer la table "film" dans la base 'cineclub'

    ##### 5. Remplir la base avec des fixtures
    5.1 Installer le bundle avec la commande : 
    "composer require --dev orm-fixtures" et le fichier scr/DataFixures/AppFixures a été créer.
    - Dans AppFixures j'ai créer un tableau qui contient 12 films. Chaque film est lui-meme un tableau avec des clés (titre, annee, realisateur, genre, note) et ses valeurs.
    - La boucle foreach prendre les films un par un.

    5.2 Avec la comande "php bin/console doctrine:fixtures:load", le données existantes dans la base cineclub vont etre suprimées avant d'inserer les nouveau films.
    - J'ai choisi l'option yes
    - Dans la base j'ai 12 films


    ##### 6. Créer des evenements (soirées films)

    6.1 J'ai créer l'entité Evenement qui represent une soiré dans la base de données avec la commande :
    "php bin/console make:entity Evenement"
    Cette entité contient 5 champs ( titre, date Evenement, lieu, description, placesMax)
    
     
    6.2 J'ai créer le contrôleur EvenementController avec la commande :
    "php bin/console make:controller EvenementController"
      
      Même si j'avais déjà un controlleur pour les films, j'ai nécessité un autre controller uniquement pour les soirées.
      Ce controller permet de faire 4 actions sur les soirées.
      * créer une soirée
      * voir la liste et la fiche d'une soirée
      * modifier une soirée
      * supprimer une soirée

    6.3 Création du dossier Twig

    # "template/evenement/index.html.twig" - neccesaaire pour : 
      * afficher toutes les soirées enregistrées dans la base de données
      * afficher leur noms, la date, le lieu et le nombre de places
      * ajouté une nouvelle soirée
      * supprimer les soirées

    # "template/evenement/show.html.twig"  - necessaire pour : 
      * afficher les informations sétaillées d'une seule soirée

    # "template/evenement/new.html.twig" - necessaire pour : 
      * afficher un formulaire pour crerr une nouvelle soirée

    # "template/evenement/edit.html.twig" - necessaire pour :
      * modifer une soirée

  
    ##### 7. Modifier un film

7.1 J'ai ajouté une option pour modifier les films existants.
Dans "src/Controller/FilmController.php", j'ai ajouté la route "film_edit" et une méthode "edit()" pour pouvoir modifier un film.

7.2 L'adresse pour l'utiliser est "/films/{id}/edit". Il faut remplacer "{id}" par le numéro du film. 
Dans mon projet, les id commencent à partir de 105, par exemple "/films/105/edit".

7.3 Comment fonctionne ma méthode edit() :

- elle cherche le film avec son numéro (id) ;
- si le film n'existe pas, ça affiche une erreur ;
- sinon, elle affiche le formulaire déjà rempli ;
- quand je clique sur « Enregistrer », le film est modifié ;
- puis je reviens sur la liste des films.

7.4 J'ai créé un nouveau fichier "templates/film/edit.html.twig". C'est la page avec le formulaire de modification.

Ce fichier contient :

- le titre « Modifier » + le nom du film ;
- le formulaire, affiché avec "form_start", "form_widget" et "form_end" ;
- un bouton « Enregistrer les modifications ».
- j'ai ajouté un bouton "Annuler" ( si on annule la modification on return sur la page pour supprimer le film)

###### 8.  Supprimer un film déjà créé dans la base

8.1 J'ai ajouté une option pour supprimer les films existants.

Dans "src/Controller/FilmController.php", j'ai ajouté la route "film_delete" et une méthode "delete()" pour pouvoir supprimer un film.

8.2 Dans "templates/film/show.html.twig", j'ai ajouté le bouton "Supprimer". Il contient un code secret caché (le jeton CSRF) et demande une confirmation avant de supprimer.

8.3 Contrairement à la partie "Modifier un film", pour cette partie "Supprimer un film" j'ai ajouté methods: ['POST'] sur la route film_delete, pour qu'un film ne puisse être supprimé qu'avec le bouton "Supprimer" créé sur la page templates/film/show.html.twig. 

Si on écrit "/films/105/supprimer" dans le navigateur, ça ne fait rien, et le code secret CSRF envoyé par le bouton prouve que la demande vient bien de ma page.

La méthode ['POST'] est plus sécurisée par rapport aux autres méthodes.

*******
Problèmes rencontrés
Les films qui ont été ajoutés au hasard n'avaient pas le bouton "Supprimer".

*******
Solution
Dans le fichier templates/film/show.html.twig, le bouton était encore à l'intérieur du {% else %}.
Je n'avais pas fermé le "if".
Après avoir mis {% endif %} juste après le else, tous les films ont le bouton "Supprimer".


##### 9. Amelioré mon projet

9.1 Un seul formulaire pour deux pages

9.2 Avant le formulaire était écrit deux fois : dans "templates/film/new.html.twig" et dans "templates/film/edit.html.twig". 

9.3 Maintenant, le formulaire est écrit une seule fois dans "templates/film/_form.html.twig"

9.4 Dans les deux fichiers new et edit j'ai rétiré tout le code et j'ai ajouté  une ligne qui dit "va chercher le formulaire dans _form.html.twig et mets ce texte sur le bouton.
* Dans new : la ligne avec « Ajouter le film ».
* Dans edit : la même ligne, mais avec « Enregistrer ».

****
9.5 Pourqoui j'ai fait ça ?
J'ai fait ça, parce que si je dois changer le formulaire, je le change à un seul endroit dans templates/film/_form.html.twig.

9.6 Messages de confirmation
Dans le FilmController, j'ai ajouté "addFlash()" (comme post-it) où j'ai écrit un message "Film ajouté", "Film modifiué" et "Film supprimé".

9.7 Ensuite le controller m'envoie sur une autre page  avec "redirectToRouter()"

9.8 Dans base.html.twig j'ai ajoute app.flashes qui lit le message et l'affiche en haut de la page.


##### 10. Rélier une soirée à un film



















      


    
      
     

