<?php

namespace App\Domain\Attachment\Command;

class DeleteAppointmentAttachmentCommand
{
    public function __construct(
        public readonly int $attachmentId,
    ) {
    }
}
