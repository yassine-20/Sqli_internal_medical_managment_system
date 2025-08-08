<?php

namespace App\Form\Type;

use App\DTO\SelectedTimeSlot;
use App\Entity\TimeSlot;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SlotSelectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('selectedTimeSlot', ChoiceType::class, [
            'choices' => $options['choices'],
            'expanded' => true,
            'multiple' => false,
            'label' => false,
            'choice_value' => 'id',
            'choice_label' => function (TimeSlot $choice) {
                $tz = new \DateTimeZone('Europe/Paris');

                $day = (clone $choice->getDay())->setTimezone($tz);
                $start = (clone $choice->getStartTime())->setTimezone($tz);
                $end = (clone $choice->getEndTime())->setTimezone($tz);

                return sprintf(
                    'Le %s de %s à %s',
                    $day->format('d/m/Y'),
                    $start->format('H:i'),
                    $end->format('H:i'),
                );
            },
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SelectedTimeSlot::class,
            'choices' => [],
        ]);
    }
}
