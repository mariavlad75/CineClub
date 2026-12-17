<?php

namespace App\DataFixtures;

use App\Entity\Evenement;
use App\Entity\Film;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Critique;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {
    }

    // Ajouter les soirées dans la methode loud():
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

    // Création des films
        $films = [
        ['id' => 1, 'titre' => 'Le Voyage de Chihiro', 'annee' => 2001, 'realisateur' => 'Hayao Miyazaki', 'genre' => 'animation', 'note' => 9],
        ['id' => 2, 'titre' => 'Parasite', 'annee' => 2019, 'realisateur' => 'Bong Joon-ho', 'genre' => 'thriller', 'note' => 9],
        ['id' => 3, 'titre' => 'Interstellar', 'annee' => 2014, 'realisateur' => 'Christopher Nolan', 'genre' => 'science-fiction', 'note' => 8, 'duree' => 169],
        ['id' => 4, 'titre' => 'Le Bon, la Brute et le Truand', 'annee' => 1966, 'realisateur' => 'Sergio Leone', 'genre' => 'western', 'note' => 8, 'duree' => 161],
        ['id' => 5, 'titre' => 'La Haine', 'annee' => 1995, 'realisateur' => 'Mathieu Kassovitz', 'genre' => 'drame', 'note' => 9, 'duree' => 118],
        ['id' => 6, 'titre' => 'Blade Runner', 'annee' => 1982, 'realisateur' => 'Ridley Scott', 'genre' => 'science-fiction', 'note' => 7],
        ['id' => 7, 'titre' => 'Le Parrain', 'annee' => 1972, 'realisateur' => 'Francis Ford Coppola', 'genre' => 'policier', 'note' => 10],
        ['id' => 8, 'titre' => 'Pulp Fiction', 'annee' => 1994, 'realisateur' => 'Quentin Tarantino', 'genre' => 'policier', 'note' => 9, 'duree' => 154],
        ['id' => 9, 'titre' => 'Amélie Poulain', 'annee' => 2001, 'realisateur' => 'Jean-Pierre Jeunet', 'genre' => 'comédie', 'note' => 8],
        ['id' => 10, 'titre' => 'Inception', 'annee' => 2010, 'realisateur' => 'Christopher Nolan', 'genre' => 'science-fiction', 'note' => 9],
        ['id' => 11, 'titre' => 'Titanic', 'annee' => 1997, 'realisateur' => 'James Cameron', 'genre' => 'drame', 'note' => 8, 'synopsis' => 'Une romance tragique à bord du célèbre bateau connu pour son naufrage.', 'duree' => 194],
        ['id' => 12, 'titre' => 'Les Évadés', 'annee' => 1994, 'realisateur' => 'Frank Darabont', 'genre' => 'drame', 'note' => 9, 'duree' => 169]
        
    ];
 
    
        $filmsCrees = [];

        foreach ($films as $film) {
            $newFilm = new Film();
            $newFilm->setTitre($film['titre']);
            $newFilm->setAnnee($film['annee']);
            $newFilm->setRealisateur($film['realisateur']);
            $newFilm->setGenre($film['genre']);
            $newFilm->setNote($film['note']);
            $newFilm->setSynopsis($film['synopsis'] ?? null);
            $newFilm->setDuree($film['duree'] ?? null);
            $manager->persist($newFilm);  
            $filmsCrees[$film['titre']] = $newFilm;
        }


        // Création des evénements
 $evenements = [
    ['titre' => 'Anniversaire Interstelar', 'dateEvenement' => '2026-11-07 20:00', 'lieu' => 'Salle Lux', 'description' => 'Projection du film Interstelar', 'placesMax' => 100, 'film' => 'Interstellar'],
    ['titre' => 'Soirée Titanic', 'dateEvenement' => '2026-11-14 19:30', 'lieu' => 'Salle Lumière', 'description' => null, 'placesMax' => 35, 'film' => 'Titanic'],
    ['titre' => 'Soirée science-fiction', 'dateEvenement' => '2026-12-18 20:30', 'lieu' => 'Salle Cinéma', 'description' => 'Projection de plusieurs films de science-fiction', 'placesMax' => 50],
    ['titre' => 'Soirée Western', 'dateEvenement' => '2027-01-22 21:00', 'lieu' => 'Salle Western', 'description' => 'Connaitre le meilleur des westerns', 'placesMax' => 40, 'film' => 'Le Bon, la Brute et le Truand'],
    ['titre' => 'Soirée Pixar', 'dateEvenement' => ' 2027-02-12 18:30', 'lieu' => 'Salle Méliès', 'description' => 'Une soirée en famille autour des films d\'animation,', 'placesMax' => 60]
];

foreach ($evenements as $data) {
            $evenement = new Evenement();
            $evenement->setTitre($data['titre']);
            $evenement->setDateEvenement(
                new \DateTimeImmutable($data['dateEvenement'])
            );
            $evenement->setLieu($data['lieu']);
            $evenement->setDescription($data['description']);
            $evenement->setPlacesMax($data['placesMax']);

            if (isset($data['film']) && isset($filmsCrees[$data['film']])) {
                $evenement->setFilm($filmsCrees[$data['film']]);
            }

    $manager->persist($evenement);
}

// Création des critiques
$critiques = [
    ['film' => 'Titanic',   'auteur' => 'Alice', 'note' => 9,  'texte' => 'Une histoire d\'amour qui reste en tête.'],
    ['film' => 'Titanic',   'auteur' => 'Bob',   'note' => 6,  'texte' => 'Un peu long, mais bien réalisé.'],
    ['film' => 'Inception', 'auteur' => 'Chloé', 'note' => 8,  'texte' => 'Un scénario très original.'],
    ['film' => 'Inception', 'auteur' => 'David', 'note' => 10, 'texte' => 'Un film captivant'],
    ['film' => 'Interstellar', 'auteur' => 'Emma',  'note' => 8,  'texte' => 'Une belle aventure dans l\'espace.'],
    ['film' => 'Interstellar', 'auteur' => 'Farid', 'note' => 5,  'texte' => 'Trop compliqué pour moi'],
    ['film' => 'Parasite', 'auteur' => 'Karim', 'note' => 9, 'texte' => 'Un très bon film.'],
    ['film' => 'La Haine', 'auteur' => 'Maria',   'note' => 8, 'texte' => 'J\'ai bien aimé.'],
];

foreach ($critiques as $data) {
    $critique = new Critique();
    $critique->setAuteur($data['auteur']);
    $critique->setNote($data['note']);
    $critique->setTexte($data['texte']);
    $critique->setFilm($filmsCrees[$data['film']]);
    $manager->persist($critique);
}

// Création des comptes
$comptes = [
    ['email' => 'admin@cineclub.fr', 'pseudo' => 'Admin', 'roles' => ['ROLE_ADMIN'], 'motDePasse' => 'admin123'],
    ['email' => 'maria@cineclub.fr', 'pseudo' => 'Maria', 'roles' => [], 'motDePasse' => 'membre123'],
    ['email' => 'karim@cineclub.fr',   'pseudo' => 'Karim',   'roles' => [], 'motDePasse' => 'membre123'],
];

foreach ($comptes as $data) {
    $user = new User();
    $user->setEmail($data['email']);
    $user->setPseudo($data['pseudo']);
    $user->setRoles($data['roles']);
    $user->setPassword($this->hasher->hashPassword($user, $data['motDePasse']));
    $manager->persist($user);
}

$manager->flush();
    }
}