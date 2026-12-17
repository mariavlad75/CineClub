# CineClub

## 1. Présentation

CineClub est une application web réalisée avec Symfony pour gérer les films d'un club de cinéma et les soirées de projection.

On peut consulte les films, les soirées et les critiques.

Les membres qui ont un compte peuvent ajouter des films et écrire des critiques.

## 2. Prérequis

- PHP 8.6 (avec l'extension 'pdo_mysql')
- Composer
- MySQL (Laragon)
- Symfony CLI
- Git

## 3. Installation

1. Démarrer Laragon(MySQL)

2. Dans le terminal, télécharger le projet:
- git clone https://github.com/mariavlad75/CineClub.git
- cd CineClub

3. Installer les dépendances:
- composer install

4. J'ai créé à la racine du projet un fichier '.env.local' avec cette ligne : 
'DATABASE_URL="mysql://root:@127.0.0.1:3306/cineclub?serverVersion=8.0.30&charset=utf8mb4"' 
Cette ligne indique à Symfony comment se connecter à ma base MySQL cineclub : avec l'utilisateur root, sans mot de passe.

5. Créer la base de données :
- php bin/console doctrine:database:create

6. Créer les tables (il faut répondre "yes") :
- php bin/console doctrine:migrations:migrate

7. Remplir la base de données (il faut répondre "yes") :
- php bin/console doctrine:fixtures:load

8. Lancer le serveur : 
- symfony serve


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
























      


    
      
     

