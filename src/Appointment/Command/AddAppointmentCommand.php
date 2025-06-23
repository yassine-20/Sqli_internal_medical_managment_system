<?php

namespace App\Appointment\Command;

use App\DTO\AppointmentInput;
use App\Entity\Appointment;

class AddAppointmentCommand extends AbstractAppointmentCommand
{
    public function execute(AppointmentInput $appointment): void
    {
        $entity = $this->mapper->map($appointment, Appointment::class);
        $this->em->persist($entity);
        $this->em->flush();
    }
}
