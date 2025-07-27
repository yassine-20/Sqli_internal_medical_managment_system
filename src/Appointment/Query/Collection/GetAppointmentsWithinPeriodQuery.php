<?php

declare(strict_types=1);

namespace App\Appointment\Query\Collection;

class GetAppointmentsWithinPeriodQuery implements AppointmentsByDateQueryInterface
{
    public function __construct(private \DateTimeInterface $start, private \DateTimeInterface $end)
    {
    }

    public function getEnd(): \DateTimeInterface
    {
        return $this->end;
    }

    public function getStart(): \DateTimeInterface
    {
        return $this->start;
    }
}
