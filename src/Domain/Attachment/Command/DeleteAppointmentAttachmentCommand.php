<?php

namespace App\Domain\Attachment\Command;

use App\Domain\Attachment\Event\PreRemoveAttachmentEvent;
use App\Entity\AppointmentAttachment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileNotFoundException;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class DeleteAppointmentAttachmentCommand implements AttachmentCommandInterface
{
    public function __construct(
        private EventDispatcherInterface $dispatcher,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param AppointmentAttachment $appointmentWithAttachment
     */
    public function execute(mixed $appointmentWithAttachment): void
    {
        $event = new PreRemoveAttachmentEvent($appointmentWithAttachment->getFilename());
        $this->dispatcher->dispatch(
            event: $event,
            eventName: 'app.appointment.attachment_uploaded.remove.handle',
        );

        // in this stage the file has been physically deleted from storage.
        $this->entityManager->remove($appointmentWithAttachment);
        $this->entityManager->flush();
    }
}
