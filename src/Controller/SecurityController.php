<?php

namespace App\Controller;

// controller créer avec la commande make:auth pour gérer la connexion et la déconnexion//

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

// ce controller va me permettre de gérer la connexion et la déconnexion//
class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]  // route pour afficher le formulaire de connexion//
    public function login(AuthenticationUtils $authenticationUtils): Response 
    {
        // if ($this->getUser()) {
        //     return $this->redirectToRoute('target_path');
        // }

        // permet de récupérer la dernière erreur d'authentification s'il y en a une//
        $error = $authenticationUtils->getLastAuthenticationError();
        // permet de récupérer le dernier nom d'utilisateur entré par l'utilisateur//
        $lastUsername = $authenticationUtils->getLastUsername();

        // permet d'afficher le formulaire de connexion//
        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]); //
    }

    #[Route(path: '/logout', name: 'app_logout')] // route pour se déconnecter//
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
