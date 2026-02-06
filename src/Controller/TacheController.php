<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\ProjetRepository;
use App\Repository\StatutRepository;
use App\Repository\TacheRepository;
use App\Form\TacheType;
use App\Entity\Tache;
use Doctrine\ORM\EntityManagerInterface;

class TacheController extends AbstractController
{

    public function __construct(
        private ProjetRepository $projetRepository,
        private TacheRepository $tacheRepository,
        private EntityManagerInterface $entityManager,
    )
    {

    }

    #[Route('/projets/{id}/taches/ajouter', name: 'app_tache_add')]
    public function ajouterTache(int $id, Request $request): Response
    {  
        $projet = $this->projetRepository->find($id);

        if(!$projet || $projet->isArchive()) {
            return $this->redirectToRoute('app_projets');
        }

        $this->verifierAccesProjet($projet);

        $tache = new Tache();

        $form = $this->createForm(TacheType::class, $tache, ['projet' => $projet]);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $tache->setProjet($projet);
            $this->entityManager->persist($tache);
            $this->entityManager->flush();
            return $this->redirectToRoute('app_projet', ['id' => $tache->getProjet()->getId()]);
        }

        return $this->render('tache/nouveau.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/taches/{id}/supprimer', name: 'app_tache_delete')]
    public function supprimerTache(int $id): Response
    {  
        $tache = $this->tacheRepository->find($id);

        if(!$tache || $tache->getProjet()->isArchive()) {
            return $this->redirectToRoute('app_projets');
        }
        $this->verifierAccesProjet($tache->getProjet());

        $this->entityManager->remove($tache);
        $this->entityManager->flush();
        
        return $this->redirectToRoute('app_projet', ['id' => $tache->getProjet()->getId()]);
    }


    #[Route('/taches/{id}', name: 'app_tache')]
    public function tache(int $id, Request $request): Response
    {  
        $tache = $this->tacheRepository->find($id);

        if(!$tache || $tache->getProjet()->isArchive()) {
            return $this->redirectToRoute('app_projets');
        }
        //permet de vérifier que l'utilisateur a accès au projet (soit admin soit employé affecté au projet)//
        $this->denyAccessUnlessGranted('acces_projet', $tache->getProjet());

        $form = $this->createForm(TacheType::class, $tache, ['projet' => $tache->getProjet()]);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            return $this->redirectToRoute('app_projet', ['id' => $tache->getProjet()->getId()]);
        }

        return $this->render('tache/tache.html.twig', [
            'form' => $form->createView(),
            'tache' => $tache,
        ]);
    }

    private function verifierAccesProjet(\App\Entity\Projet $projet): void
    {   
        // permet de vérifier que l'utilisateur a accès au projet (soit admin soit employé affecté au projet)//
        if ($this->isGranted('ROLE_ADMIN')) {
            return;
        }

        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException();
        }

        if (!$projet->getEmployes()->contains($user)) {
            throw $this->createAccessDeniedException("Vous n'avez pas accès à ce projet.");
        }
}
}
