<?php

namespace App\Appointment\Query\Collection;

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
