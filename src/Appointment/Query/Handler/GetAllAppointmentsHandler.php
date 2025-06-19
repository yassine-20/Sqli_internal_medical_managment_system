<?php

namespace App\Appointment\Query\Handler;

use App\Appointment\Query\GetAllAppointmentsQuery;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
readonly class GetAllAppointmentsHandler
{
    public function __construct(
        private AppointmentRepository $repository,
    ) {
    }

    /**
     * @return Appointment[]
     */
    public function __invoke(GetAllAppointmentsQuery $query): array
    {
        return $this->repository->findAll();
    }
}
