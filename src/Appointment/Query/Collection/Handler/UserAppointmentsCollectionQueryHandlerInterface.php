<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\UserAppointmentsCollectionQueryInterface;
use App\DTO\Appointment as AppointmentDTO;

interface UserAppointmentsCollectionQueryHandlerInterface
{
    /**
     * @param UserAppointmentsCollectionQueryInterface $query
     *
     * @return AppointmentDTO[]
     */
    public function handle(UserAppointmentsCollectionQueryInterface $query): array;
}
