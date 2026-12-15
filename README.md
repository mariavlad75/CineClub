# 1. Création du dossier CineClub

1.1. Avec la commande "symfony new cineclub --webapp" j'ai créé le dossier cineclub dans VSCode
Ensuite j'ai creer  trois controlleurs, avec son template Twig avec la commande "php bin/console make:controller ..."

1.2. - HomeController.php
   - templates/home/index.html.twig

1.3. - CineController.php qui contient les variables :club('CinéClub) et slogan('Les meilleurs films vous attendent!')
   - templates/cine/index.html.twig  

1.4. - FilmController.php, qui contient la liste de 6 films (id, titre, année, réalisateur, genre, note)
   - templates/film/index.html.twig

   - J'ai crer un autre fichier twig nommée templates/film/show.html.twig qui affiche les informations détaillées de chaque film

   - J'ai lancé le serveur avec la commande " symfony serve -d"

   ## 2. Configurer la base de données

   2.1. J'ai créé un fichier nommé .env.local qui contient les réglages personnels et il n'est pas commité sur Git avec cette ligne  

   DATABASE_URL="mysql://root:@127.0.0.1:3306/cineclub?serverVersion=8.0.30&charset=utf8mb4"

   ### 3. Créer la base de données

   3.1. Avec la commande php bin/console doctrine:database:create j'ai creer la base cineclub sur PHPMyAdmin

   3.2. Problèmes rencontrés et solutions:

     1. Problème : 
    -  La base cineclub n'apparaissait pas dans PHPMyAdmin, j'ai eu ce message d'erreur (Could not create database "app" for connection named default An exception occurred in the driver: could not find driver).
    1. Solutions : 
    - J'ai vérifié ce que Symfony lit avec la commande "php bin/console debug:dotenv"
    - J'ai constaté que la valeur qui se trouve dans .env.local n'était pas trouvée. 
    -  La DATABASE_URL trouvée est celle de .env qui affiche DATABASE_URL   postgresql://app... et qui a été créée par défaut. J'ai enregistré le fichier .env.local, qui n'avait pas été sauvegardé. C'est pour cette raison que la DATABASE_URL de .env.local n'a pas été trouvée.


    2. Problème :
   - J'ai eu toujours le message d'erreur (Could not create database "app" for connection named default An exception occurred in the driver: could not find driver).
    2. Solutions :
   - J'ai vérifie quel PHP utilise le terminal (il faut utilise celui de Laragon, pas celui de Scoop) avec les commandes :
   * where.exe php - cherche ou se trouve le programme php sur l'ordinateur et affiche le chemin
   * php -v - affiche la version de PHP
   * php --ini - affiche le fichier de configuration que ce PHP lit


     3. Problème :
   - J'ai cherche que pdo_mysql est bien dans la liste avec la commande 
     "php -m | findstr /i mysql"
   - J'ai constaté que  le terminal n'utlise pas le PHP de Laragon, mais celui de Scoop
     3. Solutions :
   Dans le terminal j'ai lancé la commande : 
   "$env:Path = "C:\laragon\bin\php\php-8.6.0-Win32-vs18-x64;" + $env:Path",
   puis verifié encore avec les deux commandes :
   "php -v"
   "php -m | findstr /i mysql"


    3.3 Résultat :
    La base bien été créée dans la base de données PHPMy Admin, avec la commande :
    "php bin/console doctrine:database:create"

    ## 4. Créer les tables (entités et migration)
    - J'ai vérifié si la table film existe dans la base avec la commande :
    "php bin/console doctrine:migrations:status", mais la base est vide.

    - Avec la commande "php bin/console make:entity Film", j'ai créé deux fichiers scr/Entity/Film.php (la description de la table) et scr/Repository/FilmRepository.php (qui a été créé automatiquement)
    - Le terminal demande ensuite les champs de la table (champ, type, précision)
    - Le champ id n'est pas créer, Symfony l'ajoute par défaut

    - Avec la commande "php bin/console make:migration" j'ai généré la migration, puis avec la commande :
    "php bin/console doctrine:migrations:migrate" j'ai creer la table "film" dans la base 'cineclub'

    ### 5. Remplir la base avec des fixtures
    5.1 Installer le bundle avec la commande : 
    "composer require --dev orm-fixtures" et le fichier src/DataFixtures/AppFixtures a été créé.
    - Dans AppFixures j'ai créer un tableau qui contient 12 films. Chaque film est lui-meme un tableau avec des clés (titre, annee, realisateur, genre, note) et ses valeurs.
    - La boucle foreach prend les films un par un.

    5.2 Avec la commande "php bin/console doctrine:fixtures:load", le données existantes dans la base cineclub vont etre supprimées avant d'inserer les nouveaux films.
    - J'ai choisi l'option yes
    - Dans la base j'ai 12 films


    #### 6. Créer des événements (soirées films)

    6.1 J'ai créer l'entité "Evenement" qui représente une soirée dans la base de données avec la commande :
    "php bin/console make:entity Evenement"
    Cette entité contient 5 champs ( titre, date Evenement, lieu, description, placesMax)
    
     
    6.2 J'ai créer le contrôleur EvenementController avec la commande :
    "php bin/console make:controller EvenementController"
      
      Même si j'avais déjà un controlleur pour les films, j'ai eu besoin d'un autre controller uniquement pour les soirées.
      Ce controller permet de faire 4 actions sur les soirées.
      * créer une soirée
      * voir la liste et la fiche d'une soirée
      * modifier une soirée
      * supprimer une soirée

    6.3 Création du dossier Twig

    # "templates/evenement/index.html.twig" - nécessaire pour : 
      * afficher toutes les soirées enregistrées dans la base de données
      * afficher leurs noms, la date, le lieu et le nombre de places
      * ajouter une nouvelle soirée
      

    # "templates/evenement/show.html.twig"  - nécessaire pour : 
      * afficher les informations détaillées d'une seule soirée
      * afficher le film au programme ou « Film à venir »
      * modifier la soirée 
      * supprimer la soirée

    # "templates/evenement/new.html.twig" - nécessaire pour : 
      * afficher un formulaire pour créer une nouvelle soirée

    # "templates/evenement/edit.html.twig" - nécessaire pour :
      * modifier une soirée

  
    ## 7. Modifier un film

7.1 J'ai ajouté une option pour modifier les films existants.
Dans "src/Controller/FilmController.php", j'ai ajouté la route "film_edit" et une méthode "edit()" pour pouvoir modifier un film.

7.2 L'adresse pour l'utiliser est "/films/{id}/edit". Il faut remplacer "{id}" par le numéro du film. 

7.3 Comment fonctionne ma méthode edit() :

- elle cherche le film avec son numéro (id) ;
- si le film n'existe pas, ça affiche une erreur ;
- sinon, elle affiche le formulaire déjà rempli ;
- quand je clique sur « Enregistrer », le film est modifié ;
- puis je reviens sur la fiche du film

7.4 J'ai créé un nouveau fichier "templates/film/edit.html.twig". C'est la page avec le formulaire de modification.

Ce fichier contient :

- le titre « Modifier » + le nom du film ;
- le formulaire, affiché avec "form_start", "form_widget" et "form_end" ;
- un bouton « Enregistrer les modifications ».
- j'ai ajouté un bouton "Annuler" ( si on annule la modification on return sur la fiche du film)

### 8.  Supprimer un film déjà créé dans la base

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


#### 9. Améliorer mon projet

9.1 Un seul formulaire pour deux pages

9.2 Avant le formulaire était écrit deux fois : dans "templates/film/new.html.twig" et dans "templates/film/edit.html.twig". 

9.3 Maintenant, le formulaire est écrit une seule fois dans "templates/film/_form.html.twig"

9.4 Dans les deux fichiers "new" et "edit" j'ai retiré tout le code et j'ai ajouté  une ligne qui dit "va chercher le formulaire dans _form.html.twig et mets ce texte sur le bouton.
* Dans new : la ligne avec « Ajouter le film ».
* Dans edit : la même ligne, mais avec « Enregistrer ».

****
9.5 Pourquoi j'ai fait ça ?
J'ai fait ça, parce que si je dois changer le formulaire, je le change à un seul endroit dans templates/film/_form.html.twig.

9.6 Messages de confirmation
Dans le FilmController, j'ai ajouté "addFlash()" (comme post-it) où j'ai écrit un message "Film ajouté", "Film modifié" et "Film supprimé".

9.7 Ensuite le controller m'envoie sur une autre page  avec "redirectToRoute()"

9.8 Dans base.html.twig j'ai ajouté "app.flashes" qui lit le message et l'affiche en haut de la page.


## 10. Relier une soirée à un film
- Une soirée projette un seul film.
- Un film peut être projeté à plusieurs soirées.
- Pour ça j'ai utilisé la relation "ManyToOne".

10.1 L'entité "Evenement" et la propriété "film" existaient déjà.

10.2 J'ai ajouté :
- dans "Film.php" : la propriété "$evenements" (qui contient la liste de ses soirées).
- le formulaire : une liste déroulante permet de choisir un film, ou aucun.
- la fiche d'une soirée : elle affiche "Au programme" : titre du film » (avec un lien), ou "Film à venir".
- la fiche d'un film : elle affiche ses soirées, ou "Aucune soirée prévue".
- les fixtures : trois soirées ont un film.
- la suppression : j'ai corrigé l'erreur expliquée ci-dessous :
* dans la base de données, la colonne "film_id" de la table "evenement" contient l'id du film.
* demandé dans l'énoncé, j'ai supprimé un film projeté à une soirée, et j'ai eu une erreur
* dans "Evenement.php" j'ai ajouté : "#[ORM\JoinColumn(onDelete: 'SET NULL')]" - qui signifie "Si le film est supprimé, la soirée reste et son film_id devient NULL (Film à venir)".
* faire la migration


### 11. Les relation
* 11.1  Ajouter la section "Commentaires"

* Au début, j'ai créé l'entité "Commentaires.php", avec la commande "php bin/console make:entity Commentaire", et j'ai ajouté la relation "film" (ManyToOne).

* J'ai créé un CRUD avec la commande avec la commande "php bin/console make:crud Commentaire", et tous les fichiers ont été créés automatiquement.

* Le CRUD avait été généré avant la relation, donc le champ "film" n'était pas dans le formulaire. Je l'ai ajouté à la main dans "CommentaireType".php"

* J'ai créé une branche pour travailler sans risque : git switch -c critiques.

* J'ai créé l'entité "Critique" ou j'ai ajouté 4 champs (auteur, note, texte, creeLe)
- dans l'entité j'ai ajouté un constructeur qui remplit "creeLe avec la date du jour.
- j'ai fait une migration

* Création le CRUD de "Critique" 
- Dans le navigateur j'ai ouvert /critique, puis j'ai créé une critique avec un texte :

Exemple : 
![alt text](image.png)
- j'ai modifié la critique
- j'ai supprimé la critique


* J'ai supprimé le champ ""creeLe" du formulaire situé dans "CritiqueType, car la date est remplie automatiquement par le constructeur "CritiqueController.php". 
L'utilisateur ne doit pas la choisir ni la modifié.

* J'ai traduit en français les textes des templates qui génèren (titres, boutons, liens "back to list", "edit", "delete"…).

* Dans "Critique.php" j'ai ajoute :
- auteur obligatoire
- note entre 0 et 10
- texte de 10 caractères minimum

* Dans templates/home/base/html.twig j'ai ajouté un lien "Critiques" dans le meniu.

11.2 Relier les critiques aux films

* Dans "Critique.php" j'ai ajouté :
- la relation entre "Critique" et "Film" avec la commande "make:entity Critique"

* Dans "Critique.php", la propriété film a été ajoutée (ManyToOne, inversedBy: 'critiques', nullable: false) avec getFilm() et setFilm()

* Dans "Film.php", la propriété critiques (OneToMany, mappedBy: 'film') a été ajoutée, initialisée dans le constructeur, avec getCritiques(), addCritique() et removeCritique()

* J'ai géré la migration

* Dans phpMyAdmin la table "critique" contient bien la nouvelle colonne "film_id" (INT, non nulle), liée à "film.id" par une clé étrangère.


11.3 Le film dans le formulaire et la liste
* J'ai ajouté dans "Critique type" le champ film sous forme de liste déroulante avec "EntityType" qui affiche les titres des films avec "choice_label" avec la premiére option "Choisir un film"

* J'ai créé trois critiques sur deux films différentes :

Exemple :
![alt text](image-1.png)

* J'ai ajouté dans "templates/critique/index.html.twig" une colonne "Film" qui affiche le titre du film et renvoie vers sa fiche

* Dans "templates/critique/show.index.html" j'ai ajouté un paragraphe qui affiche le titre du film et l'année lié à la critique.

Exemple : 
![alt text](image-3.png)

* CSS
- j'ai ajouté un espace entre les colonnes du tableau dans "templates/critique/index.html.twig" avec une règle CSS ("padding: 4px 12px;" sur "table td, table th"), pour que la date, le titre du film et les "Actions" ne soient plus collés.

Exemple : 
![alt text](image-2.png)

11.4 Les critiques sur la fiche d’un film

* Dans "templates/film/show.html.twig" :
- pour chaque film j'ai ajouté les nombre des critiques (si existe) avec l'auteur, la note, la date et le texte.

Exemple : 
![alt text](image-4.png)

- si la critique n'existe pas, un message "Pas encore de critique" s'affiche.

Exemple : 
![alt text](image-5.png)


* Dans "Film.php" j'ai ajouté la méthode "getMoyenneCritiques(): ?float" : 
- qui affiche la moyenne des notes des critiques (si existe), et si il n'y a pas des critiques qui s'afiche O.

Exemple :
 ![alt text](image-6.png)

- s'il n'y a pas des critiques la méthode renvoie "null", qui s'affiche 0.

Exemple :
![alt text](image-7.png)

* Dans "templates/film/show.html.twig" j'affiche la moyenne des critiques avec "{{ film.moyenneCritiques|number_format(1, ',') }}" arrondié à une décimale

* Dans "templates/film/show.html.twig", j'ai ajouté un lien "Écrire une critique" qui apparaît sur la fiche de chaque film et renvoie vers le formulaire pour creer une nouvelle critique.

Exemple : 
![alt text](image-8.png)


11.4 Supprimer un film critiqué

* Dans l'entité "Critique.php", j'ai ajouté "onDelete: 'CASCADE' à l'attribut "#[ORM\JoinColumn" de la propriété "film", qui signifie que si on supprime un film, automatiquement les critiques seront supprimées.

11.5 Les fixtures

* J'ai ajouté dans "AppFixtures.php" 6 critiques réparties sur 3 films (Titanic, Inception, Interstellar), avec des notes différentes.

 Exemple :
 ![alt text](image-9.png)























      


    
      
     

