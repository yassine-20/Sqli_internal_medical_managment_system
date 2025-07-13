<?php

namespace App\Service;

use App\DTO\Appointment;
use App\Repository\AppointmentRepository;

class AppointmentAvailabilityChecker
{
    public function __construct(private AppointmentRepository $repository)
    {
    }

    public function isUnavailable(Appointment $appointment): bool
    {
        $visitDate = $appointment->visitDate;
        $doctorCn = $appointment->doctor?->cn ?? null;
        $collaboratorCn = $appointment->collaborator?->cn ?? null;

        if (!$doctorCn || !$visitDate) {
            return true;
        }

        return $this->repository->hasConflictOnDate($visitDate, $doctorCn, $collaboratorCn);
    }
}
