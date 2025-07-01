<?php

namespace App\Appointment\Query\Item;

class AppointmentGetByIdQuery
{
    public function __construct(public readonly int $appointmentId)
    {
    }
}
