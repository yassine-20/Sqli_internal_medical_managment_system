<?php

namespace App\Appointment\Query;

class GetAppointmentByIdQuery
{
    public function __construct(
        public readonly int $id
    )
    {}

}