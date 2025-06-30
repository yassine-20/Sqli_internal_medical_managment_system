<?php

namespace App\Appointment\Command;

use App\DTO\Appointment as AppointmentDto;
use App\Entity\Appointment;

class AddAppointmentCommand extends AbstractAppointmentCommand
{
    public function execute(AppointmentDto $appointment): void
    {
        $entity = $this->mapper->map($appointment, Appointment::class);
        $this->em->persist($entity);
        $this->em->flush();
    }
}
