<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\Entity\Invitation;
use App\User\Query\Collection\GetDoctorsQueryQuery;
use App\User\Query\Collection\GetSegregatedUsersHandlerInterface;
use App\User\Query\Collection\GetUsersQueryQuery;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InvitationType extends AbstractType
{
    public function __construct(
        private GetSegregatedUsersHandlerInterface $queryHandler,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('collaborator', UserChoiceType::class, [
                'choices' => $this->retrieveCollaborators(),
                'placeholder' => 'Select a collaborator',
            ])
            ->add('doctor', UserChoiceType::class, [
                'choices' => $this->retrieveDoctors(),
                'placeholder' => 'Choose a doctor',
            ])
            ->add('timeSlots', CollectionType::class, [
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

    private function retrieveCollaborators(): array
    {
        return $this->queryHandler->handle(new GetUsersQueryQuery());
    }

    private function retrieveDoctors(): array
    {
        return $this->queryHandler->handle(new GetDoctorsQueryQuery());
    }
}
