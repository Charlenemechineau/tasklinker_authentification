<?php

namespace App\Repository;

use App\Entity\Projet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Projet>
 *
 * @method Projet|null find($id, $lockMode = null, $lockVersion = null)
 * @method Projet|null findOneBy(array $criteria, array $orderBy = null)
 * @method Projet[]    findAll()
 * @method Projet[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProjetRepository extends ServiceEntityRepository
{
    //permet de gérer les requêtes liées à l'entité Projet//
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Projet::class);
    }

public function findProjetsPourUtilisateur($user)
{
    if ($user->isChefDeProjet()) { //
        return $this->createQueryBuilder('p') // permet de créer une requête pour récupérer les projets auxquels l'utilisateur a accès//
            ->where('p.archive = false') // permet de filtrer les projets archivés pour ne pas les afficher dans la liste des projets auxquels l'utilisateur a accès//
            ->getQuery()
            ->getResult();
    }

    return $this->createQueryBuilder('p')
        ->join('p.employes', 'e') // permet de faire une jointure entre la table projet et la table employe pour pouvoir filtrer les projets auxquels l'utilisateur a accès//
        ->where('e = :user')       // permet de filtrer les projets auxquels l'utilisateur a accès en vérifiant que l'utilisateur est bien dans la liste des employés affectés au projet//
        ->andWhere('p.archive = false') // permet de filtrer les projets archivés pour ne pas les afficher dans la liste des projets auxquels l'utilisateur a accès//
        ->setParameter('user', $user) // permet de passer l'utilisateur en paramètre de la requête pour pouvoir filtrer les projets auxquels l'utilisateur a accès//
        ->getQuery() // permet d'exécuter la requête et de récupérer les résultats sous forme d'objets Projet//
        ->getResult();  //  permet de récupérer les résultats de la requête sous forme d'un tableau d'objets Projet//
}
}
