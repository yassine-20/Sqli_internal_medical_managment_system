<?php

namespace App\Appointment\Command;

use App\Entity\Appointment;

readonly class AddAppointmentCommand
{
    public function __construct(
        public Appointment $appointment,
    ) {
    }
}
