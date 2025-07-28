<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\Entity\TimeSlot;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Form\EventSubscriber\TimeSlotDurationSubscriber;

class TimeSlotType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('day', DateType::class, [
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
            ->add('duration', IntegerType::class, [
                'label' => 'Durée (minutes)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex: 30',
                    'min' => 1,
                    'class' => 'form-control',
                ],
            ])
            ->add('endTime', TimeType::class, [
                'input' => 'datetime',
                'widget' => 'single_text',
                'label' => false,
                'input_format' => 'H:i',
                'required' => false,
                'attr' => [
                    'readonly' => true, 
                    'class' => 'form-control',
                ],
            ])
            ->addEventSubscriber(new TimeSlotDurationSubscriber()); 
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TimeSlot::class,
        ]);
    }
}
