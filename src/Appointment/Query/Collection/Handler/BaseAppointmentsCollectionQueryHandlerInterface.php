<?php

declare(strict_types=1);

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\AppointmentsByDateQueryInterface;
use App\Appointment\Query\Collection\AppointmentsQueryInterface;

interface BaseAppointmentsCollectionQueryHandlerInterface
{
    public function handle(AppointmentsQueryInterface $query): array;

    public function handleByTime(AppointmentsByDateQueryInterface $query): array;
}
