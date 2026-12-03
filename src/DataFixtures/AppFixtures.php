<?php

namespace App\DataFixtures;

use App\Entity\Film;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    
    public function load(ObjectManager $manager): void
    {
        $films = [
        ['id' => 1, 'titre' => 'Le Voyage de Chihiro', 'annee' => 2001, 'realisateur' => 'Hayao Miyazaki', 'genre' => 'animation', 'note' => 9],
        ['id' => 2, 'titre' => 'Parasite', 'annee' => 2019, 'realisateur' => 'Bong Joon-ho', 'genre' => 'thriller', 'note' => 9],
        ['id' => 3, 'titre' => 'Interstellar', 'annee' => 2014, 'realisateur' => 'Christopher Nolan', 'genre' => 'science-fiction', 'note' => 8],
        ['id' => 4, 'titre' => 'Le Bon, la Brute et le Truand', 'annee' => 1966, 'realisateur' => 'Sergio Leone', 'genre' => 'western', 'note' => 8],
        ['id' => 5, 'titre' => 'La Haine', 'annee' => 1995, 'realisateur' => 'Mathieu Kassovitz', 'genre' => 'drame', 'note' => 9],
        ['id' => 6, 'titre' => 'Blade Runner', 'annee' => 1982, 'realisateur' => 'Ridley Scott', 'genre' => 'science-fiction', 'note' => 7],
        ['id' => 7, 'titre' => 'Le Parrain', 'annee' => 1972, 'realisateur' => 'Francis Ford Coppola', 'genre' => 'policier', 'note' => 10],
        ['id' => 8, 'titre' => 'Pulp Fiction', 'annee' => 1994, 'realisateur' => 'Quentin Tarantino', 'genre' => 'policier', 'note' => 9],
        ['id' => 9, 'titre' => 'Amélie Poulain', 'annee' => 2001, 'realisateur' => 'Jean-Pierre Jeunet', 'genre' => 'comédie', 'note' => 8],
        ['id' => 10, 'titre' => 'Inception', 'annee' => 2010, 'realisateur' => 'Christopher Nolan', 'genre' => 'science-fiction', 'note' => 9],
        ['id' => 11, 'titre' => 'Titanic', 'annee' => 1997, 'realisateur' => 'James Cameron', 'genre' => 'drame', 'note' => 8],
        ['id' => 12, 'titre' => 'Les Évadés', 'annee' => 1994, 'realisateur' => 'Frank Darabont', 'genre' => 'drame', 'note' => 9],
    ];

    
        foreach ($films as $film) {
            $newFilm = new Film();
            $newFilm->setTitre($film['titre']);
            $newFilm->setAnnee($film['annee']);
            $newFilm->setRealisateur($film['realisateur']);
            $newFilm->setGenre($film['genre']);
            $newFilm->setNote($film['note']);
            $manager->persist($newFilm);   
        }

        $manager->flush();              
    }
}
