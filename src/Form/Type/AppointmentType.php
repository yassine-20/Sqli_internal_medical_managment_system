<?php

namespace App\Form\Type;

use App\Entity\Appointment;
use App\DTO\User;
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
            ->add('collaboratorCn', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(fn(User $user) => $user->displayName  , $options['collaborators']),
                    array_map(fn(User $user) => $user->cn, $options['collaborators'])
                ),
                'placeholder' => 'select a Collaborator',
                'required' => true,
                'label' => 'Collaborator *',
            ])

            ->add('doctor', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(fn(User $user) => $user->cn, $options['doctors']),
                    array_map(fn(User $user) => $user->displayName, $options['doctors'])
                ),
                'placeholder' => 'select a doctor',
                'required' => true,
                'label' => 'Doctor *',
            ])
            ->add('visitDate', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Date & time *',
            ])
            ->add('visitType', ChoiceType::class, [
                'choices' => [
                    'Visite annuelle' => 'annual',
                    'Visite spontanée' => 'spontaneous',
                    'Visite d\'embauche' => 'hiring',
                    'Absence prolongée' => 'prolonged_absence',
                    'Congé maternité' => 'maternity',
                    'Accident de travail' => 'work_accident',
                ],
                'placeholder' => 'Sélectionner un type',
                'required' => true,
                'label' => 'Type de Visite *',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Enregistrer',
                'attr' => ['class' => 'btn btn-success d-none'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appointment::class,
            'collaborators' => [],
            'doctors' => [],
        ]);
    }
}
