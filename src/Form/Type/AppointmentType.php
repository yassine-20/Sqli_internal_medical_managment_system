<?php

namespace App\Form\Type;

use App\DTO\Appointment;
use App\DTO\User;
use App\Enum\VisitType;
use App\User\Query\Collection\GetDoctorsQueryQuery;
use App\User\Query\Collection\GetUsersQueryQuery;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentType extends AbstractType
{
    public function __construct(private GetSegregatedUsersQueryHandler $queryHandler)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Step 1 fields
            ->add('collaborator', ChoiceType::class, [
                'choices' => $this->retrieveCollaborators(),
                'choice_value' => 'cn',
                'choice_label' => fn (?User $user) => $user?->displayName ?? '',
                'placeholder' => 'Sélectionnez un collaborateur',
                'required' => true,
                'label' => 'Collaborateur *',
            ])
            ->add('doctor', ChoiceType::class, [
                'choices' => $this->retrieveDoctors(),
                'choice_value' => 'cn',
                'choice_label' => fn (?User $doctor): string => $doctor ? $doctor->displayName : '',
                'placeholder' => 'Choisissez un médecin',
                'required' => true,
                'label' => 'Médecin *',
            ])
            ->add('visitType', ChoiceType::class, [
                'choices' => VisitType::choices(),
                'placeholder' => 'Sélectionnez un type',
                'required' => true,
                'label' => 'Type de visite *',
            ])

            // Step 2 fields
            ->add('visitDate', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Date & heure de la visite *',
                'html5' => true,
                'attr' => [
                    'min' => (new \DateTime())->format('Y-m-d\TH:i'),
                    'class' => 'form-control',
                    'data-toggle' => 'tooltip',
                    'title' => 'Entrez la date et l\'heure du rendez-vous (dates passées non autorisées)',
                ],
            ])
            ->add('invitations', CollectionType::class, [
                'entry_type' => InvitationType::class, // you create this next
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'label' => 'Créneaux horaires',
                'prototype' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appointment::class,
            'attr' => [
                'novalidate' => 'novalidate',
            ],
        ]);
    }

    private function retrieveCollaborators(): array
    {
        return $this->queryHandler->handle(new GetUsersQueryQuery());
    }

    private function retrieveDoctors(): array
    {
        return $this->queryHandler->handle(new GetDoctorsQueryQuery());
    }
}
