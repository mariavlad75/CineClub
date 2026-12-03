<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class FilmController extends AbstractController
{

    #[Route('/films', name: 'film_index')]
public function index(FilmRepository $repository): Response
{
    return $this->render('film/index.html.twig', [
        'titre' => 'Tous les films',
        'films' => $repository->findBy([], ['annee' => 'DESC'])
    ]);
}

#[Route('/films/{id}', name: 'film_show', requirements: ['id' => '\d+'])]
public function show(int $id, FilmRepository $repository): Response
{
    $film = $repository->find($id);

    if ($film === null) {
        throw $this->createNotFoundException("Le film $id n'existe pas");
    }

    return $this->render('film/show.html.twig', [
        'film' => $film
    ]);
}
}

