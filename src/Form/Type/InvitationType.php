<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\Entity\Invitation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InvitationType extends AbstractType
{
    public function getParent(): string
    {
        return BaseCommonType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('timeSlots', CollectionType::class, [
            'entry_type' => TimeSlotType::class,
            'entry_options' => [
                'label' => false,
            ],
            'allow_delete' => true,
            'allow_add' => true,
            'label' => false,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Invitation::class,
        ]);
    }
}
