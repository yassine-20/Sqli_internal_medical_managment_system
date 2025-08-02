<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\User\Query\Collection\GetDoctorsQuery;
use App\User\Query\Collection\GetSegregatedUsersHandlerInterface;
use App\User\Query\Collection\GetUsersQuery;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;

class BaseCommonType extends AbstractType
{
    public function __construct(
        private GetSegregatedUsersHandlerInterface $queryHandler,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('collaborator', UserChoiceType::class, [
            'choices' => $this->retrieveCollaborators(),
            'placeholder' => 'Sélectionner un collaborateur',
            'required' => false,
        ])
            ->add('doctor', UserChoiceType::class, [
                'choices' => $this->retrieveDoctors(),
                'placeholder' => 'Sélectionner un docteur',
                'required' => false,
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
