# 1. Creation dossier CineClub

1.1. Avec la commande "symfony new cineclub --webapp" j'ai creer le folder cineclub dans VSCode
Ensuite j'ai creer  trois controleurs, avec son template Twig avec la commande "php bin/console make:controller ..."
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


    ******** 
    Petit problème :

Les IDs des films commencent à 33 et vont jusqu'à 44.

Ce problème est apparu après avoir exécuté plusieurs fois la commande suivante :

"php bin/console doctrine:fixtures:load"

???? Probleme à regler

Les id des films doivent commencer à partir de 1.








      


    
      
     

