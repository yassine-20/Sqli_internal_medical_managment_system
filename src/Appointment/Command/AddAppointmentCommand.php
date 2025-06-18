<?php

namespace App\Appointment\Command;

use App\Entity\Appointment;

class AddAppointmentCommand
{
    public function __construct(
        public readonly Appointment $appointment
    ) {}
}