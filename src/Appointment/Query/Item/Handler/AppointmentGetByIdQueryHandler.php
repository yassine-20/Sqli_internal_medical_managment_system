<?php

namespace App\Appointment\Query\Item\Handler;

use App\Appointment\Query\Item\AppointmentGetByIdQuery;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;

class AppointmentGetByIdQueryHandler
{
    public function __construct(private readonly AppointmentRepository $repository)
    {
    }

    public function handle(AppointmentGetByIdQuery $query): ?Appointment
    {
        return $this->repository->find($query->appointmentId);
    }
}
