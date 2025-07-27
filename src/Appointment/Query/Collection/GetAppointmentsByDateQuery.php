<?php

namespace App\Appointment\Query\Collection;

class GetAppointmentsByDateQuery implements AppointmentsByDateQueryInterface
{
    public function __construct(private string $interval)
    {
    }

    /**
     * @throws \DateMalformedStringException
     */
    public function getEnd(): \DateTimeInterface
    {
        return new \DateTime($this->interval.' 23:59:59');
    }

    /**
     * @throws \DateMalformedStringException
     */
    public function getStart(): \DateTimeInterface
    {
        return new \DateTime($this->interval.' midnight');
    }
}
