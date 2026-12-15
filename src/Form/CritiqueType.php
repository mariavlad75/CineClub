<?php

namespace App\Form;

use App\Entity\Critique;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Film;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class CritiqueType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('auteur')
            ->add('note')
            ->add('texte')
            ->add('film', EntityType::class, [
                 'class' => Film::class,
                 'choice_label' => 'titre',
                 'placeholder' => 'Choisir un film',
])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Critique::class,
        ]);
    }
}
