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
    ) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEdit = $options['is_edit'] ?? false;

        // Collaborateur
        $builder->add('collaborator', ChoiceType::class, [
            'choices' => $this->retrieveCollaborators(),
            'choice_value' => 'cn',
            'choice_label' => fn (?User $c) => $c ? $c->displayName : '',
            'label' => 'Collaborateur *',
            'disabled' => $isEdit,      // Lecture seule si édition
            'mapped' => !$isEdit,       // Non mappé si édition
        ]);

        // Médecin
        $builder->add('doctor', ChoiceType::class, [
            'choices' => $this->retrieveDoctors(),
            'choice_value' => 'cn',
            'choice_label' => fn (?User $d) => $d ? $d->displayName : '',
            'label' => 'Médecin *',
            'disabled' => $isEdit,
            'mapped' => !$isEdit,
        ]);

        // Date & heure
        $builder->add('visitDate', DateTimeType::class, [
            'widget' => 'single_text',
            'label' => 'Date & Heure *',
            'html5' => true,
            'disabled' => $isEdit,
            'mapped' => !$isEdit,
        ]);

        // Type de visite
        $builder->add('visitType', ChoiceType::class, [
            'choices' => VisitType::choices(),
            'label' => 'Type de visite *',
            'disabled' => $isEdit,
            'mapped' => !$isEdit,
        ]);

        // Seul champ modifiable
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
            'is_edit' => false, // ✅ Option personnalisée
        ]);

        $resolver->setAllowedTypes('is_edit', 'bool'); // ✅ Doit être booléen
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
