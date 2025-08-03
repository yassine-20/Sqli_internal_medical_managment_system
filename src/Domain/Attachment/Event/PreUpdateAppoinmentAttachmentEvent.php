<?php

declare(strict_types=1);

namespace App\Domain\Attachment\Event;

use App\DTO\AppointmentWithAttachment;

class PreUpdateAppoinmentAttachmentEvent
{
    public function __construct(private AppointmentWithAttachment $object)
    {
    }

    public function getObject(): AppointmentWithAttachment
    {
        return $this->object;
    }

    public function setObject(AppointmentWithAttachment $object): void
    {
        $this->object = $object;
    }
}
