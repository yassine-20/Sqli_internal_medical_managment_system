<?php

namespace App\Appointment\Query\Collection;

class AppointmentsForDoctorQuery implements AppointmentsQueryInterface
{
    public function __construct(
        public readonly string $doctorCn,
    ) {
    }
}
