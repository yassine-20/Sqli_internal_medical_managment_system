<?php

namespace App\Form\Type;

use App\DTO\Appointment;
use App\DTO\User;
use App\Enum\VisitType;
use App\User\Query\Collection\GetDoctorsQuery;
use App\User\Query\Collection\GetSegregatedUsersHandlerInterface;
use App\User\Query\Collection\GetUsersQuery;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentType extends AbstractType
{
    public function __construct(
        private GetSegregatedUsersHandlerInterface $queryHandler,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('collaborator', ChoiceType::class, [
                'choices' => $this->retrieveCollaborators(),
                'choice_value' => 'cn',
                'choice_label' => fn (?User $collaborator): string => $collaborator ? $collaborator->displayName : '',
                'placeholder' => 'Select a collaborator',
                'required' => true,
                'label' => 'Collaborator *',
            ])
            ->add('doctor', ChoiceType::class, [
                'choices' => $this->retrieveDoctors(),
                'choice_value' => 'cn',
                'choice_label' => fn (?User $doctor): string => $doctor ? $doctor->displayName : '',
                'placeholder' => 'Choose a doctor',
                'required' => true,
                'label' => 'Doctor *',
            ])
            ->add('visitDate', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Date & time *',
                'html5' => true,
                'attr' => [
                    'min' => (new \DateTime())->format('Y-m-d\TH:i'),
                    'class' => 'form-control',
                    'data-toggle' => 'tooltip',
                    'title' => 'Entrez la date et l\'heure du rendez-vous (dates passées non autorisées)',
                ],
            ])
            ->add('visitType', ChoiceType::class, [
                'choices' => VisitType::choices(),
                'placeholder' => 'select a type',
                'required' => true,
                'label' => 'Type de visite *',
            ])
            ->add('modificationReason', CKEditorType::class, [
                'label' => 'Motif de modification',
                'required' => false,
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
        return $this->queryHandler->handle(new GetUsersQuery());
    }

    private function retrieveDoctors(): array
    {
        return $this->queryHandler->handle(new GetDoctorsQuery());
    }
}
