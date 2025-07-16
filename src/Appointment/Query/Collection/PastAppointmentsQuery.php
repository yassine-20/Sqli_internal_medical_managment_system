<?php

namespace App\Appointment\Query\Collection;

class PastAppointmentsQuery
{
    public function __construct(
        public readonly ?string $collaboratorCn = null,
        public readonly ?string $visitType = null, // en string (ex: "VISITE_PERIODIQUE")
    ) {}
}
