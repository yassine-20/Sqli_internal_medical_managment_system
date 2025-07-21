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
            'choice_label' => fn (TimeSlot $choice) => \sprintf(
                "Le %s du %s jusqu'au %s",
                $choice->getDay()->format('d/m/Y'),
                $choice->getStartTime()->format('H:i'),
                $choice->getEndTime()->format('H:i'),
            ),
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
