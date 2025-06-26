<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\AppointmentsCollectionQueryInterface;

interface AppointmentsCollectionQueryHandlerInterface
{
    public function handle(AppointmentsCollectionQueryInterface $query): array;
}
