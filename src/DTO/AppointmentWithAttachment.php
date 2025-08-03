<?php

declare(strict_types=1);

namespace App\DTO;

class AppointmentWithAttachment
{
    public function __construct(
        public Appointment $appointment,
        public mixed $file = null,
        public ?string $title = null,
        public ?string $orignalName = null,
    ) {
    }
}
