<?php

namespace App\Doctor\Report\Query;

class GetReportByAppointmentQuery
{
    public function __construct(
        public readonly int $appointmentId,
    ) {
    }
}
