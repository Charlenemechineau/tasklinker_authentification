<?php

namespace App\Controller;

use App\Entity\Employe;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface; // va me permettre de hasher le mot de passe//
use Symfony\Component\Routing\Annotation\Route; // permet de définir la route du controller de ma page d'inscription//

// ce controller va me permettre de gérer l'inscription d'un employé//
class RegistrationController extends AbstractController
{
    #[Route('/inscription', name: 'app_register')] 
    public function register(
        Request $request,                   // va me permettre de gérer la requête HTTP//
        EntityManagerInterface $entityManager, // va me permettre d'interagir avec la base de données//
        UserPasswordHasherInterface $passwordHasher  // va me permettre de hasher le mot de passe//
    ): Response
    {
        $employe = new Employe();

        $form = $this->createForm(RegistrationFormType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // permet de récupérer le mot de passe en clair depuis le formulaire//
            $plainPassword = $form->get('plainPassword')->getData();

            // permet de hacher le mot de passe et de le socker dans l'entité employe//
            $hashedPassword = $passwordHasher->hashPassword($employe, $plainPassword);
            $employe->setPassword($hashedPassword);

            // Permet de stocker en base de données les valeurs par défaut car non présentes dans le formulaire //
            $employe->setDateArrivee(new \DateTimeImmutable());
            $employe->setStatut('CDI');
            $employe->setRoles(['ROLE_USER']);

            // va ensuite ajouter les données de l'employé en base de données//
            $entityManager->persist($employe);
            $entityManager->flush();

            // une fois l'employé enregistré, je le redirige vers la page d'accueil//
            return $this->redirectToRoute('app_welcome');
        }
        // permet de afficher le formulaire d'inscription//
        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}
