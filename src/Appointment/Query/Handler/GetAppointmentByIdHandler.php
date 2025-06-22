<?php

namespace App\Appointment\Query\Handler;

use App\Appointment\Query\Interface\GetAppointmentByIdQueryInterface;
use App\Entity\Appointment;


readonly class GetAppointmentByIdHandler
{
    public function __construct()
    {
    }

    public function handle(GetAppointmentByIdQueryInterface $query): ?Appointment
    {
        return $query->get();
    }
}
