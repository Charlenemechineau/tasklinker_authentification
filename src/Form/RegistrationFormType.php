<?php

namespace App\Form;

use App\Entity\Employe;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface; // permet de construire le formulaire//
use Symfony\Component\OptionsResolver\OptionsResolver; // permet de configurer les options du formulaire//
use Symfony\Component\Form\Extension\Core\Type\PasswordType; // permet de définir un champ de type mot de passe//
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;// permet de définir un champ de type mot de passe avec confirmation//

class RegistrationFormType extends AbstractType
{
    // permet de construire le formulaire d'inscription//
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('prenom')
            ->add('email')
            ->add('plainPassword', RepeatedType::class, [  // va me permettre de définir un champ de mot de passe avec confirmation//
                'type' => PasswordType::class,             // type de champ mot de passe//
                'mapped' => false,                          // ce champ va me permettre de récupérer le ot de passe et ensuite de le hacher avant de le stocker en base de données//
                'first_options' => [
                    'label' => 'Mot de passe',
                ],
                'second_options' => [
                    'label' => 'Confirmation du mot de passe',
                ],
            ]);
    }

    // permet de configurer les options du formulaire//
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([                 //va définir par défault que ce formulaire est lié à l'entité Employe//
            'data_class' => Employe::class,      
        ]);
    }
}
