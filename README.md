# CineClub

## 1. Présentation

CineClub est une application web réalisée avec Symfony pour gérer les films d'un club de cinéma et les soirées de projection.
Les membres qui ont déjà un compte peuvent ajouter des films et écrire des critiques.

## 2. Prérequis

- PHP 8.6 (avec l'extension 'pdo_mysql')
- Composer
- MySQL (Laragon)
- Symfony CLI
- Git

## 3. Instalation. Commandes utlisées

* Créer le projet et lancer le serveur
- symfony new cineclub --webapp
- symfony serve -d

* Vérifier PHP et la configuration
- where.exe php
- php -v
- php --ini
- php -m | findstr /i mysql
- $env:Path = "C:\laragon\bin\php\php-8.6.0-Win32-vs18-x64;" + $env:Path
- php bin/console debug:dotenv

* Contrôleurs, entités et CRUD
- php bin/console make:controller
- php bin/console make:controller EvenementController
- php bin/console make:entity Film
- php bin/console make:entity Evenement
- php bin/console make:entity Commentaire
- php bin/console make:entity Critique
- php bin/console make:crud Commentaire
- php bin/console make:crud Critique
- php bin/console make:user

* Base de données
- php bin/console doctrine:database:create
- php bin/console make:migration
- php bin/console doctrine:migrations:status
- php bin/console doctrine:migrations:migrate

* Fixtures
- composer require --dev orm-fixtures
- composer require --dev fakerphp/faker
- php bin/console doctrine:fixtures:load

* Git
- git status
- git switch -c critiques
- git switch main
- git branch
- git add .
- git commit -m "message"
- git pull origin main
- git merge comptes
- git push
- git push --force-with-lease --set-upstream origin main

* Installer le projet depuis GitHub
- git clone https://github.com/mariavlad75/CineClub.git
- cd CineClub
- composer install

## 4. Comptes de test

Pour essayer mon site, dans les fixtures j'ai créé trois comptes.

Email : admin@cineclub.fr      Mot de passe : admin123      Rôle : Administrateur
Email : maria@cineclub.fr      Mot de passe : membre123     Rôle : Membre
Email : karim@cineclub.fr      Mot de passe : membre123     Rôle : Membre

Avec le compte administrateur, je peux supprimer un film ou modifier une critique. 
Avec les deux comptes membre (Maria et Karim), c'est possible f'ajouter un film et écrire une critique, mais pas supprimer un film.

## 5. Fonctionnalités

* Pour tout le monde :

- voir la liste des films, leurs fiches et leur critiques
- voir un filml au hasard
- voir les soirées et leur fiche
- ajouter, modifier et supprimer une soirée
- créer un compe, se connecter et se déconnecter

* Pour un membre :

- ajouter et modifier un film
- écrire une critique

* Pour un admnistrateur

- il voir tout ce qu'un membre fait
- peut supprimer un film
- modifier et supprimer une critique
























      


    
      
     

