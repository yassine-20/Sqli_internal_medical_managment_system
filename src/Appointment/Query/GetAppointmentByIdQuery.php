<?php

namespace App\Appointment\Query;

use App\Appointment\Query\Interface\GetAppointmentByIdQueryInterface;
use App\Repository\AppointmentRepository;

class GetAppointmentByIdQuery implements GetAppointmentByIdQueryInterface
{
    public function __construct(
        private int $id,
        private AppointmentRepository $repository,
    ) {
    }

    public function get(): ?\App\Entity\Appointment
    {
        return $this->repository->find($this->id);
    }
}
