<?php

namespace App\Appointment\Command;

use App\DTO\Appointment;
use App\Repository\AppointmentRepository;

class ConfirmAppointmentCommand implements AppointmentCommandInterface
{
    public function __construct(
        private AppointmentRepository $appointmentRepository,
    ) {
    }

    public function execute(Appointment $appointment): void
    {
        $visitDate = $appointment->visitDate;
        $doctorCn = $appointment->doctor?->cn ?? null;
        $collaboratorCn = $appointment->collaborator?->cn ?? null;

        if (!$doctorCn || !$visitDate) {
            throw new \InvalidArgumentException('Le medecin et la date sont obligatoires.');
        }

        if ($this->appointmentRepository->hasConflictOnDate(
            $visitDate,
            $doctorCn,
            $collaboratorCn
        )) {
            throw new \RuntimeException('Le docteur ou le collaborateur a deja un rendez-vous a cette date.');
        }
    }
}
