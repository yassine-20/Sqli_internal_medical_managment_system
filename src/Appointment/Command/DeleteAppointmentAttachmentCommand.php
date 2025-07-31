<?php

namespace App\Appointment\Command;

class DeleteAppointmentAttachmentCommand
{
    public function __construct(
        public readonly int $attachmentId
    ) {}
}
