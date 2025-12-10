<?php

namespace App\Form;

use App\Entity\Player;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PlayerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        //Ponemos en cada add el label a la traducción correspondiente, recordemos que se puede hacer aquí o en el twig del formulario.
        //Después del nombre original del campo en inglés tenemos el "type", en un principio pusimos null pero en ese espacio pondremos el tipo de campo
        $builder
            ->add('name', null, ['label' => 'Nombre'])
            ->add('lastName', null, ['label' => 'Apellido'])
            ->add('age', RangeType::class, ['label' => 'Edad'])
            ->add('team', ChoiceType::class,['choices' =>[
                'Valencia' => 'Valencia',
                'Madrid' => 'Madrid',
                'Barcelona' => 'Barcelona'],
                'label' => 'Equipo'])
            ->add('goals', null, ['label' => 'Goles'])
            ->add('cards', null, ['label' => 'Carta'])
            ->add('birthDate', DateType::class, [
                 'widget' => 'single_text',
                 'label' => 'Fecha de Nacimiento'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Player::class,
        ]);
    }
}
