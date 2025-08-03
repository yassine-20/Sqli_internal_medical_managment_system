<?php

declare(strict_types=1);

namespace App\Domain\Attachment\Event;

class PreRemoveAttachmentEvent
{
    public function __construct(private ?string $attachmentPath)
    {
    }

    public function getAttachmentPath(): ?string
    {
        return $this->attachmentPath;
    }

    public function setAttachmentPath(?string $attachmentPath): void
    {
        $this->attachmentPath = $attachmentPath;
    }
}
