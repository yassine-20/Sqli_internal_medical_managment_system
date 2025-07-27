<?php

namespace App\Appointment\Query\Collection;

interface AppointmentsByDateQueryInterface extends AppointmentsQueryInterface
{
    public function getEnd(): \DateTimeInterface;

    public function getStart(): \DateTimeInterface;
}
