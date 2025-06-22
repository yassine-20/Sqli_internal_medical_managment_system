<?php

namespace App\Appointment\Query\Handler;

use App\Appointment\Query\Interface\GetAllAppointmentsQueryInterface;
use App\Entity\Appointment;


readonly class GetAllAppointmentsHandler
{
    public function __construct(

    ) {
    }

    /**
     * @return Appointment[]
     */
    public function handle(GetAllAppointmentsQueryInterface $query): array
    {
        return $query->all();
    }
}
