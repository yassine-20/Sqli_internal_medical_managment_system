<?php

declare(strict_types=1);

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\AppointmentsQueryInterface;
use App\DTO\Appointment as AppointmentDTO;

interface BaseAppointmentsCollectionQueryHandlerInterface
{
    /**
     * @param AppointmentsQueryInterface $query
     *
     * @return AppointmentDTO[]
     */
    public function handle(AppointmentsQueryInterface $query): array;
}
