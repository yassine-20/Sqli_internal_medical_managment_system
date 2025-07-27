<?php

namespace App\Appointment\Query\Collection;

interface AppointmentsByDateQueryInterface extends AppointmentsQueryInterface
{
    public function getCustomDate(string $customDateFromFormat): \DateTime;
}
