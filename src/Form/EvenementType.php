<?php

namespace App\Form;


use App\Entity\Evenement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Film;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

// Cette classe décrit le formulaire d'une soirée (les champs à remplir)
class EvenementType extends AbstractType
{

// C'est la méthode où on vas contruire le formulaire, avec $buider qui c'est un constructeur, on ajoutes les champs un par un avec ->add()
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        // Un champ string pour le titre
            ->add('titre')

            // Un champ pour la date et l'heure saisies dans un seul champ
            ->add('dateEvenement', DateTimeType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])

            // Un champ string pour le lieu
            ->add('lieu')

            // Un champ text pour la description (facultatif)
            ->add('description')

            // Un champ int pour le nombre de places
            ->add('placesMax')

            // Un champ permettant de sélectionner un film
            ->add('film', EntityType::class, [
                'class' => Film::class,
                'choice_label' => 'titre',
                'required' => false,
                'placeholder' => 'Aucun film pour le moment',
                'label' => 'Film projeté',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        // // On dit au formulaire qu'il remplit un objet Evenement (l'objet qui a ete créer dans src/Controller/EvenementController.php )
        $resolver->setDefaults([
            'data_class' => Evenement::class,
        ]);
    }
}
