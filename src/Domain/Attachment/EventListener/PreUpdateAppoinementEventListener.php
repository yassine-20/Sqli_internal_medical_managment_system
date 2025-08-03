<?php

declare(strict_types=1);

namespace App\Domain\Attachment\EventListener;

use App\Domain\Attachment\Event\PreRemoveAttachmentEvent;
use App\Domain\Attachment\Event\PreUpdateAppoinmentAttachmentEvent;
use App\File\Uploader;
use League\Flysystem\FilesystemException;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class PreUpdateAppoinementEventListener
{
    public function __construct(
        private Uploader $uploader,
        private LoggerInterface $logger,
    ) {
    }

    #[AsEventListener(event: 'app.appointment.attachment_uploaded.handle', priority: 100)]
    public function handleAttachmentUpload(PreUpdateAppoinmentAttachmentEvent $event): void
    {
        // perform upload
        $object = $event->getObject();
        if (!$object->file instanceof UploadedFile) {
            return;
        }

        $object->orignalName = $object->file->getClientOriginalName();
        $newName = $this->uploader->upload($object->file);
        $object->file = $newName;

        $event->setObject($object);
    }

    #[AsEventListener(event: 'app.appointment.attachment_uploaded.remove.handle', priority: 100)]
    public function handleRemoveAttachment(PreRemoveAttachmentEvent $event): void
    {
        $path = $event->getAttachmentPath();

        try {
            $this->uploader->delete($path);
            $event->setAttachmentPath(null);
        } catch (FilesystemException $e) {
            $this->logger->info('[DELETE ATTACHMENT FAILURE]', [
                'exception' => $e->getMessage(),
            ]);

            return;
        }
    }
}
