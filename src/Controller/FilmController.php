<?php

namespace App\Controller;

// Nous avons besoin de "use" pour importer les classes que nous allons utliser dans ce controller.
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Film;
use App\Form\FilmType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\FilmRepository;

// Ce controller est dedié à la gestion des films. 
// Il contient toutes les routes et actions pour afficher, créer, modifier et supprimer des films.
final class FilmController extends AbstractController
{

 // Page qui affiche tous les films, du plus récent au plus ancien
    #[Route('/films', name: 'film_index')]
    public function index(FilmRepository $repository): Response
    {
        return $this->render('film/index.html.twig', [
            'titre' => 'Tous les films',
            'films' => $repository->findBy([], ['annee' => 'DESC']),
        ]);
    }

    // Formulaire pour créer un nouveau film et l'ajouter dans la base de données.
    #[Route('/films/nouveau', name: 'film_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
{
    // Création d'un film vide
    $film = new Film();

    // Création du formulaire à partir de la classe FilmType et du film vide.
    $form = $this->createForm(FilmType::class, $film);

    // On récupère les données ce que l'utilisateur a saisies dans le formulaire.
    $form->handleRequest($request);


// Si le formulaire est bien rempli et validé, on récupere le film et on l'ajout dans la base de données.
    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($film);
        $em->flush();

        // On affiche un message de réussite et on redirige vers la page de détail du film.
        $this->addFlash('success', 'Le film « ' .$film->getTitre().' « a été ajouté.');
        return $this->redirectToRoute('film_show', ['id' => $film->getId()]);
    }
// Si le formulaire n'est pas bien rempli ou validé, on affiche le formulaire à l'utilisateur pour qu'il puisse le remplir correctement.
    return $this->render('film/new.html.twig', [
        'form' => $form,
    ]);
}

    // Un film au hasard
    #[Route('/films/hasard', name: 'film_hasard')]
    public function hasard(FilmRepository $repository): RedirectResponse
    {
        $films = $repository->findAll();

        if (count($films) === 0) {
            throw $this->createNotFoundException("Aucun film dans la base : impossible d'en choisir un au hasard.");
        }

        $film = $films[array_rand($films)];

        return $this->redirectToRoute('film_show', ['id' => $film->getId()]);
    }

   

    // Les 3 films les mieux notés
    #[Route('/films/top', name: 'film_top')]
    public function top(FilmRepository $repository): Response
    {
        // On récupère les 3 films les mieux notés en utlisant la méthode findBy() du repository (de la meilleure note à la mois bonne note).
        return $this->render('film/index.html.twig', [
            'titre' => 'Top 3 des films',
            'films' => $repository->findBy([], ['note' => 'DESC'], 3),
        ]);
    }

    // Films filtrés par genre (exemple : /films/genre/Drame)
    #[Route('/films/genre/{genre}', name: 'film_genre')]
    public function genre(string $genre, FilmRepository $repository): Response
    {
        // On récupère les films du genre demandé en utlisant la méthode findBy() du repository.
        return $this->render('film/index.html.twig', [
            'titre' => "Films de genre $genre",
            'films' => $repository->findBy(['genre' => $genre]),
        ]);
    }

    // Le détail d'un film(exemple : /films/105)
    #[Route('/films/{id}', name: 'film_show', requirements: ['id' => '\d+'])]
    public function show(int $id, FilmRepository $repository): Response
    {
        // On cherche le film avec son id.
        $film = $repository->find($id);

    // Si le film n'existe pas, on affiche une page d'erreur 404.
        if ($film === null) {
            throw $this->createNotFoundException("Le film $id n'existe pas");
        }
    // Si le film existe, on affiche la page de détail du film.
        return $this->render('film/show.html.twig', [
            'film' => $film,
        ]);
    }

    // Editer un film existent dans la base. 
    #[Route('/films/{id}/edit', name: 'film_edit')]
public function edit(int $id, Request $request, FilmRepository $repository, EntityManagerInterface $em) : Response
{
    $film = $repository->find($id);

    if ($film === null) {
        throw $this->createNotFoundException("Le film $id n'existe pas");
    }
// On crée le formukaire à partir de la classe FilmType et du film existant.
        $form = $this->createForm(FilmType::class, $film);

        // On récupère les données ce que l'utilisateur a modifié
        $form->handleRequest($request);


        // Si le formulaire est bien rempli et validé, on enregistré les modifications dans la base de données.
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            // On revient sur la liste des films.
            return $this->redirectToRoute('film_index');
        }

        // Sinon on affiche le formulaire à l'utlisateur pour qu'il puisse le remplir correctement.
        return $this->render('film/edit.html.twig', [
            'form' => $form,
            'film' => $film
        ]);
    }

    // Supprimer un film existant dans la base.
   #[Route('/films/{id}/supprimer', name: 'film_delete', methods: ['POST'])]
   public function delete(int $id, Request $request, FilmRepository $repository, EntityManagerInterface $em): Response
   {

    // On cherche le film dans la base avec son id 
    $film = $repository->find($id);


    // Si le film n'existe pas, on affiche une erreur avec le messaage "Le film 5 n'existe pas"
    if ($film === null) {
        throw $this->createNotFoundException("Le film $id n'existe pas");
    }

    // On vérifie que la commande vient bien du button "Supprimer" creer dans "template/film/show.html.twig"
    // Si oui, on supprime le film
    // Si non, on ne fait rien
    if ($this->isCsrfTokenValid('delete' . $film->getId(), $request->request->get('_token'))) {
        $em->remove($film);
        $em->flush();
    }

    // On revient sur la liste des films.
    return $this->redirectToRoute('film_index');
}
}
