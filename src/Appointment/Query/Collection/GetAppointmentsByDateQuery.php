<?php

namespace App\Appointment\Query\Collection;

class GetAppointmentsByDateQuery implements AppointmentsByDateQueryInterface
{
    public function __construct(private string $interval)
    {
    }

    public function getCustomDate(string $customDateFromFormat): \DateTime
    {
        $wantedDate = $this->interval.' '.$customDateFromFormat;

        return new \DateTime($wantedDate);
    }
}
