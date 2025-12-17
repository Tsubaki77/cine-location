<?php

namespace App\Form;

use App\Entity\Movie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;

class MovieType extends AbstractType
{
   public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre du film',
                'attr' => [
                    'class' => 'form-control bg-secondary text-white border-0 mb-3',
                    'placeholder' => 'Ex: Inception'
                ],
                'label_attr' => ['class' => 'text-white']
            ])
            ->add('poster', TextType::class, [
                'label' => 'URL de l\'affiche (Image)',
                'attr' => [
                    'class' => 'form-control bg-secondary text-white border-0 mb-3',
                    'placeholder' => 'https://...'
                ],
                'label_attr' => ['class' => 'text-white']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Synopsis',
                'attr' => [
                    'class' => 'form-control bg-secondary text-white border-0 mb-3',
                    'rows' => 5,
                    'placeholder' => 'Résumé du film...'
                ],
                'label_attr' => ['class' => 'text-white']
            ])
            ->add('price', MoneyType::class, [
                'label' => 'Prix de location',
                'currency' => 'EUR',
                'attr' => [
                    'class' => 'form-control bg-secondary text-white border-0 mb-3',
                    'placeholder' => '3.99'
                ],
                'label_attr' => ['class' => 'text-white']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Movie::class,
        ]);
    }
}
