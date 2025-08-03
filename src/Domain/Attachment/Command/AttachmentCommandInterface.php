<?php

declare(strict_types=1);

namespace App\Domain\Attachment\Command;

interface AttachmentCommandInterface
{
    /**
     * @param mixed $appointmentWithAttachment the DTO with attachment
     */
    public function execute(mixed $appointmentWithAttachment): void;
}
