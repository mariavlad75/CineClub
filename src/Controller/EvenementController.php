<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Form\EvenementType;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Ce contrôleur gère toutes les pages des soirées
class EvenementController extends AbstractController
{
    // Afficher toutes les soirées
    #[Route('/soirees', name: 'evenement_index')]
    public function index(EvenementRepository $repo): Response
    {
        return $this->render('evenement/index.html.twig', [
            // findBy([], ...) = toutes les soirées, triées par date (de la plus récente à la plus ancienne)
            'evenements' => $repo->findBy([], ['dateEvenement' => 'ASC']),
        ]);
    }

    // Afficher le formulaire et enregistre la nouvelle soirée
    #[Route('/soirees/nouvelle', name: 'evenement_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        // On crée une soirée vide
        $evenement = new Evenement();

        // On crée le formulaire lié à cette soirée
        $form = $this->createForm(EvenementType::class, $evenement);

        // Le formulaire lit ce que l'utilisateur a envoyé
        $form->handleRequest($request);

        // Si le formulaire est envoyé et validé 
        if ($form->isSubmitted() && $form->isValid()) {
            // On prépare l'ajout en base
            $em->persist($evenement); 
            // Enregistrer dans la base base
            $em->flush();           

            // On va sur la fiche de la nouvelle soirée
            return $this->redirectToRoute('evenement_show', ['id' => $evenement->getId()]);
        }

        // Sinon on affiche le formulaire (vide avec les erreurs)
        return $this->render('evenement/new.html.twig', ['form' => $form]);
    }

    // Afficher une seule soirée
    #[Route('/soirees/{id}', name: 'evenement_show', requirements: ['id' => '\d+'])]
    public function show(Evenement $evenement): Response
    {
        // Pour trouve la soiréé un ecrit l'id dans le navigateur
        return $this->render('evenement/show.html.twig', ['evenement' => $evenement]);
    }

    // Modifier le formulaire déjà rempli et enregistre les changements
    #[Route('/soirees/{id}/modifier', name: 'evenement_edit')]
    public function edit(Evenement $evenement, Request $request, EntityManagerInterface $em): Response
    {
        // Le formulaire est rempli avec les infos actuelles de la soirée
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $em->flush();

            return $this->redirectToRoute('evenement_show', ['id' => $evenement->getId()]);
        }

        return $this->render('evenement/edit.html.twig', [
            'form' => $form,
            'evenement' => $evenement,
        ]);
    }

    // Supprimer soirée puis revient à la liste
    #[Route('/soirees/{id}/supprimer', name: 'evenement_delete')]
    public function delete(Evenement $evenement, EntityManagerInterface $em): Response
    {
        $em->remove($evenement); 
        $em->flush();            

        return $this->redirectToRoute('evenement_index');
    }
}