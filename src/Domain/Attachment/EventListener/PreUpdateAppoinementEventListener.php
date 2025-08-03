<?php

declare(strict_types=1);

namespace App\Domain\Attachment\EventListener;

use App\Domain\Attachment\Event\PreUpdateAppoinmentEvent;
use App\File\Uploader;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class PreUpdateAppoinementEventListener
{
    public function __construct(
        private Uploader $uploader,
    ) {
    }

    #[AsEventListener(event: 'app.appointment.attachment_uploaded.handle', priority: 100)]
    public function handleAttachmentUpload(PreUpdateAppoinmentEvent $event): void
    {
        // perform upload
        $object = $event->getObject();
        if (!$object->file instanceof UploadedFile) {
            return;
        }

        $newName = $this->uploader->upload($object->file);
        $object->file = $newName;
        $event->setObject($object);
    }
}
