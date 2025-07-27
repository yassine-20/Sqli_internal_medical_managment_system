<?php

declare(strict_types=1);

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\AppointmentsByDateQueryInterface;

interface PeriodicAppointmentsCollectionQueryHandlerInterface
{
    public function handleAppointmentsWithPeriodicQuery(AppointmentsByDateQueryInterface $query): array;
}
