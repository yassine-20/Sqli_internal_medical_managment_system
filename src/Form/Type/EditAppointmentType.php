<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;

class EditAppointmentType extends AbstractType
{
    public function getParent(): string
    {
        return AppointmentType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->remove('collaborator')
            ->remove('doctor')
            ->remove('visitDate')
            ->remove('visitType')
            ->remove('appointmentType');
    }
}
