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
        $doctorCn = $appointment->doctor?->cn;
        $collaboratorCn = $appointment->collaborator?->cn;

        if ($appointment->timeSlotId) {
            return $this->repository->hasConflictOnTimeSlot(
                $appointment->timeSlotId,
                $doctorCn,
                $collaboratorCn
            );
        }

        if (!$doctorCn || !$appointment->visitDate) {
            return true;
        }

        return $this->repository->hasConflictOnDate(
            $appointment->visitDate,
            $doctorCn,
            $collaboratorCn
        );
    }
}
