<?php

namespace App\Appointment\Command;

use App\DTO\Appointment;
use App\Repository\AppointmentRepository;

class ConfirmAppointmentCommand extends AbstractAppointmentCommand
{
    public function execute(Appointment $appointment): void
    {
        /** @var AppointmentRepository $repostory */
        $repostory = $this->em->getRepository(Appointment::class);

        $visitDate = $appointment->visitDate;
        $doctorCn = $appointment->doctor?->cn;
        $collaboratorCn = $appointment->collaborator?->cn;

        if (!$doctorCn || !$visitDate) {
            throw new \InvalidArgumentException('Le medecin et la date sont obligatoires.');
        }

        if ($repostory->hasConflictOnDate($visitDate, $doctorCn, $collaboratorCn)) {
            throw new \RuntimeException('Le docteur ou le collaborateur a deja un rendez-vous a cette date.');
        }
    }
}
