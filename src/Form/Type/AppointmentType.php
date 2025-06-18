<?php

namespace App\Form\Type;

use App\DTO\AppointmentInput;
use App\DTO\Collaborator;
use App\DTO\Doctor;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $builder
            ->add('collaborator', ChoiceType::class, [
                'choices' => $options['collaborators'],
                'choice_value' => 'cn',
                'choice_label' => fn(?Collaborator $collaborator): string =>
                $collaborator ? $collaborator->displayName : '',
                'choice_attr'  => fn(?Collaborator $collaborator): array =>
                $collaborator ? ['class' => 'collab-'.strtolower($collaborator->cn)] : [],
                'placeholder'  => 'select an collab',
                'required'     => true,
                'label'        => 'Collaborator *',
            ])
            ->add('doctor', ChoiceType::class, [
                'choices'      => $options['doctors'],
                'choice_value' => 'cn',
                'choice_label' => fn(?Doctor $doctor): string =>
                $doctor ? $doctor->displayName : '',
                'placeholder'  => 'select an doctor',
                'required'     => true,
                'label'        => 'Doctor *',
            ])
            ->add('visitDate', DateTimeType::class, [
                'widget' => 'single_text',
                'label'  => 'Date & time *',
            ])
            ->add('visitType', ChoiceType::class, [
                'choices'  => [
                    'Visite annuelle'     => 'annual',
                    'Visite spontanée'    => 'spontaneous',
                    'Visite dembauche'  => 'hiring',
                    'Absence prolongée'   => 'prolonged_absence',
                    'Congé maternité'     => 'maternity',
                    'Accident de travail' => 'work_accident',
                ],
                'placeholder' => 'select an type',
                'required'    => true,
                'label'       => 'Type de visite *',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'save',
                'attr'  => ['class' => 'btn btn-success d-none'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'    => AppointmentInput::class,
            'collaborators' => [],
            'doctors'       => [],
        ]);
    }
}
