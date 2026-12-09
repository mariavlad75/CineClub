<?php

namespace App\Form;

use App\Entity\Film;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre du film',
                'attr' => ['placeholder' => 'Ex : La Haine'],
            ])
            ->add('annee', IntegerType::class, [
                'label' => 'Année de sortie',
                'attr' => [
                    'placeholder' => 'Ex : 1995',
                    'min' => 1895,
                    ],
            ])
            ->add('realisateur', TextType::class, [
                'label' => 'Réalisé par',
                'attr' => ['placeholder' => 'Ex : Mathieu Kassovitz'],
            ])
            ->add('genre', ChoiceType::class, [
                'label' => 'Genre',
                'choices' => [
                    'Action' => 'Action',
                    'Comédie' => 'Comédie',
                    'Drame' => 'Drame',
                    'Horreur' => 'Horreur',
                    'Science-Fiction' => 'Science-Fiction',
                ],
            ])
            ->add('note', IntegerType::class, [
                'label' => 'Note du club (sur 10)',
                'attr' => [
                'placeholder' => 'Ex : 4',
                'min' => 0,
                'max' => 10,
                ],
            ])
            ->add('synopsis', TextType::class, [
                'label' => 'Synopsis',
                'attr' => ['placeholder' => 'Ex : Un film sur la vie dans les banlieues'],
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (minutes)',
                'attr' => ['placeholder' => 'Ex : 106'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Film::class,
        ]);
    }
}
