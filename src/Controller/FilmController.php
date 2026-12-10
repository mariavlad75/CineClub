<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Film;
use App\Form\FilmType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\FilmRepository;


final class FilmController extends AbstractController
{

 // Tous les films, du plus récent au plus ancien
    #[Route('/films', name: 'film_index')]
    public function index(FilmRepository $repository): Response
    {
        return $this->render('film/index.html.twig', [
            'titre' => 'Tous les films',
            'films' => $repository->findBy([], ['annee' => 'DESC']),
        ]);
    }

    // Formulaire de création
    #[Route('/films/nouveau', name: 'film_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
{
    $film = new Film();
    $form = $this->createForm(FilmType::class, $film);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($film);
        $em->flush();

        $this->addFlash('success', 'Le film « ' .$film->getTitre().' « a été ajouté.');
        return $this->redirectToRoute('film_show', ['id' => $film->getId()]);
    }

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
        return $this->render('film/index.html.twig', [
            'titre' => 'Top 3 des films',
            'films' => $repository->findBy([], ['note' => 'DESC'], 3),
        ]);
    }

    // Films filtrés par genre
    #[Route('/films/genre/{genre}', name: 'film_genre')]
    public function genre(string $genre, FilmRepository $repository): Response
    {
        return $this->render('film/index.html.twig', [
            'titre' => "Films de genre $genre",
            'films' => $repository->findBy(['genre' => $genre]),
        ]);
    }

    // Le détail d'un film
    #[Route('/films/{id}', name: 'film_show', requirements: ['id' => '\d+'])]
    public function show(int $id, FilmRepository $repository): Response
    {
        $film = $repository->find($id);

        if ($film === null) {
            throw $this->createNotFoundException("Le film $id n'existe pas");
        }

        return $this->render('film/show.html.twig', [
            'film' => $film,
        ]);
    }

    // Formulaire pour éditer un film existent dans la base. 

    #[Route('/films/{id}/edit', name: 'film_edit')]
public function edit(int $id, Request $request, FilmRepository $repository, EntityManagerInterface $em) : Response
{
    $film = $repository->find($id);

    if ($film === null) {
        throw $this->createNotFoundException("Le film $id n'existe pas");
    }

        $form = $this->createForm(FilmType::class, $film);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            
            $em->flush();

            return $this->redirectToRoute('film_index');
        }

        return $this->render('film/edit.html.twig', [
            'form' => $form,
            'film' => $film
        ]);
    }

}
