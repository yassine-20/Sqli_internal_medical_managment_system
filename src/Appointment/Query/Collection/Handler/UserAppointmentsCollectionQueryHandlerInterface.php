<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\UserAppointmentsCollectionQueryInterface;

interface UserAppointmentsCollectionQueryHandlerInterface
{
    public function handle(UserAppointmentsCollectionQueryInterface $query): array;
}
