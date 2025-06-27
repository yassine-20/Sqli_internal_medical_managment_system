<?php

namespace App\Appointment\Command;

use App\DTO\AppointmentInput;
use App\Entity\Appointment;

class DeleteAppointmentCommand extends AbstractAppointmentCommand
{
    public function execute(AppointmentInput $appointment): void
    {
        $appointmentIdentifier = $appointment->identifier;

        $entity = $this->em
            ->getRepository(Appointment::class)
            ->find($appointmentIdentifier);

        $this->em->remove($entity);
        $this->em->flush();
    }
}
