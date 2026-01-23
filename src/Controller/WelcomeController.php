<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class WelcomeController extends AbstractController
{
    #[Route('/welcome', name: 'app_welcome')]   // permet de définir la route du controller de ma page d'accueil//
    public function index(): Response     // permet de gérer l'affichage de la page d'accueil//
    {
        return $this->render('welcome/index.html.twig');
    }
}