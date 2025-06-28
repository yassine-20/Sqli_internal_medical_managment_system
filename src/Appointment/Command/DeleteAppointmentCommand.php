<?php

namespace App\Appointment\Command;

use App\DTO\AppointmentInput;
use App\Entity\Appointment;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DeleteAppointmentCommand extends AbstractAppointmentCommand
{
    public function execute(AppointmentInput $appointment): void
    {
        $appointmentIdentifier = $appointment->identifier;

        /** @var Appointment|null $entity */
        $entity = $this->em
            ->getRepository(Appointment::class)
            ->find($appointmentIdentifier);

        if (!$entity) {
            throw new NotFoundHttpException('Appointment not found');
        }

        $this->em->remove($entity);
        $this->em->flush();
    }
}
