<?php

namespace App\Appointment\Query;

use App\Repository\AppointmentRepository;
use App\Entity\Appointment;

class GetAppointmentByIdQuery implements GetAppointmentByIdQueryInterface
{
    public function __construct(
        private int $id,
        private AppointmentRepository $repository,
    ) {
    }

    public function get(): ?Appointment
    {
        return $this->repository->find($this->id);
    }
}
