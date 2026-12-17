<?php
namespace App\Controller;

use App\Repository\FilmRepository;
use App\Repository\EvenementRepository;
use App\Repository\CritiqueRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/accueil', name: 'app_home')]
    public function index(
        FilmRepository $repository,
        EvenementRepository $evenementRepository,
        CritiqueRepository $critiqueRepository
    ): Response {
        $evenementsAVenir = $evenementRepository->findAVenir();

        return $this->render('home/index.html.twig', [
            'nbFilms' => $repository->count([]),
            'top' => $repository->findBy([], ['note' => 'DESC'], 3),
            'derniers' => $repository->findBy([], ['id' => 'DESC'], 3),
            'dernieresCritiques' => $critiqueRepository->findBy([], ['id' => 'DESC'], 3),
            'prochaineSoiree' => $evenementsAVenir[0] ?? null,
        ]);
    }
}