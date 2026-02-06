<?php

namespace App\Security\Voter;

use App\Entity\Employe;
use App\Entity\Projet;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class ProjetVoter extends Voter
{
    //permet de définir les permissions d'accès aux projets en fonction du rôle de l'utilisateur (admin ou collaborateur affecté au projet)//
    protected function supports(string $attribute, mixed $subject): bool 
    {
        // Je verifie que l'attribut est "acces_projet" et que le sujet est une instance de Projet
        return $attribute === 'acces_projet' && $subject instanceof Projet;
    }

        //permet de définir les permissions d'accès aux projets en fonction du rôle de l'utilisateur (admin ou collaborateur affecté au projet)//
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();// permet de récupérer l'utilisateur connecté//

         // Si l'utilisateur n'est pas connecté, on refuse l'accès
         if (!$user) {
            return false;
        }

        // Si l'utilisateur n'est pas un employé, on refuse l'accès
        if (!$user instanceof Employe) {
            return false;
        }
        // On vérifie que le projet est bien celui que l'on veut vérifier
        $projet = $subject;

        // Admin → accès à tous les projets
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }

        // Collaborateur → seulement si assigné
        return $projet->getEmployes()->contains($user);
    }
}