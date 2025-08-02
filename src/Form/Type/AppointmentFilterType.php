<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\Enum\VisitType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentFilterType extends AbstractType
{
    public function getParent(): string
    {
        return BaseCommonType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('visitType', EnumType::class, [
            'class' => VisitType::class,
            'required' => false,
            'placeholder' => 'Sélectionner un type de visite',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => '_filter_events_token',
        ]);
    }
}
