<?php

namespace App\Form;

use App\Entity\Employe;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType; //import pour l'ajout du champ date//
use Symfony\Component\Form\Extension\Core\Type\EmailType; //import pour l'ajout du champ email//
use Symfony\Component\Form\Extension\Core\Type\ChoiceType; //import pour l'ajout du champ statut//

class EmployeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $builder
        ->add('nom')
        ->add('prenom')
        ->add('email', EmailType::class)
        ->add('statut')
        ->add('dateArrivee', DateType::class, [
            'widget' => 'single_text',
            'label' => 'Date d\'entrée'
        ])
        ->add('role', ChoiceType::class, [    //permet d'ajouter un champ pour définir le rôle de l'employé//
            'mapped' => false, // ce champ ne sera pas mappé à une propriété de l'entité Employe, il servira uniquement à définir le rôle de l'employé lors de la modification//
            'label' => 'Rôle',
            'choices' => [
                'Collaborateur' => 'ROLE_USER',    // renvoi un tableau avec le rôle ROLE_USER pour un collaborateur//
                'Chef de projet' => 'ROLE_ADMIN', // renvoie un tableau avec le rôle ROLE_ADMIN pour un chef de projet//
            ],
            'data' => $options['current_role'], // permet de définir la valeur par défaut du champ en fonction du rôle actuel de l'employé//
        ])
    ;
}

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Employe::class,
            'current_role' => 'ROLE_USER', // permet de définir le rôle par défaut à ROLE_USER//
        ]);
    }
}
