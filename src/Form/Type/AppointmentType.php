<?php

namespace App\Form\Type;

use App\DTO\Appointment;
use App\Enum\VisitType;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentType extends AbstractType
{
    public function getParent(): string
    {
        return BaseCommonType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('visitDate', DateTimeType::class, [
            'widget' => 'single_text',
            'label' => 'Date & Heure *',
            'html5' => true,
        ]);

        $builder->add('visitType', ChoiceType::class, [
            'choices' => VisitType::choices(),
            'label' => 'Type de visite *',
        ]);

        $builder->add('modificationReason', CKEditorType::class, [
            'label' => 'Motif de modification',
            'required' => false,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appointment::class,
            'attr' => ['novalidate' => 'novalidate'],
        ]);
    }
}
