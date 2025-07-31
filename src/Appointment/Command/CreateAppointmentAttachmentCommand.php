<?php

namespace App\Appointment\Command;

use App\Entity\Appointment;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class CreateAppointmentAttachmentCommand
{
    public function __construct(
        public readonly int $appointmentId,
        public readonly string $label,
        public readonly UploadedFile $file
    ) {}
}
