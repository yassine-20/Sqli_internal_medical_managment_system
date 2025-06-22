<?php

namespace App\Appointment\Query;

use App\Appointment\Query\Interface\GetAllAppointmentsQueryInterface;
use App\Repository\AppointmentRepository;

readonly class GetAllAppointmentsQuery implements GetAllAppointmentsQueryInterface
{
    public function __construct(
        private AppointmentRepository $repository,
    ) {
    }

    public function all(): array
    {
        return $this->repository->findAllAppointments();
    }
}
