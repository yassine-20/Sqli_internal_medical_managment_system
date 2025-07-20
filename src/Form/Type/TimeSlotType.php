<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\Entity\TimeSlot;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TimeSlotType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('day', DateType::class, [
            'widget' => 'single_text',
            'html5' => false,
            'format' => 'yyyy-MM-dd',
            'attr' => [
                'autocomplete' => 'off',
            ],
        ])
            ->add('startTime', TimeType::class, [
                'input' => 'datetime',
                'widget' => 'single_text',
                'label' => false,
                'input_format' => 'H:i',
            ])
            ->add('endTime', TimeType::class, [
                'input' => 'datetime',
                'widget' => 'single_text',
                'label' => false,
                'input_format' => 'H:i',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TimeSlot::class,
        ]);
    }
}
