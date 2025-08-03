<?php

namespace App\Domain\Attachment\Command;

use App\Domain\Attachment\Event\PreUpdateAppoinmentAttachmentEvent;
use App\Domain\Attachment\Factory\DefaultAppointmentAttachmentFactory;
use App\DTO\AppointmentWithAttachment;
use App\Entity\Appointment as AppointmentEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final readonly class CreateAppointmentAttachmentCommand implements AttachmentCommandInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EventDispatcherInterface $dispatcher,
        private DefaultAppointmentAttachmentFactory $appointmentAttachmentFactory,
    ) {
    }

    public function execute(mixed $appointmentWithAttachment): void
    {
        // first make sure that the given entity is found to not have orphan files.
        /** @var AppointmentEntity $appointment */
        $appointment = $this->entityManager->getRepository(AppointmentEntity::class)
            ->find($appointmentWithAttachment->appointment->identifier);

        if (null === $appointment) {
            throw new NotFoundHttpException('Appointment not found');
        }

        /*
         * this event is dispatched to handle the upload of the attachment. it generates the unique file name and
         * attach it to the **AppointmentWithAttachment** object related to the event.
         *
         * @see src/Domain/Attachment/EventListener/PreUpdateAppoinementEventListener.php:25
         */
        $event = new PreUpdateAppoinmentAttachmentEvent($appointmentWithAttachment);
        $this->dispatcher->dispatch(
            eventName: 'app.appointment.attachment_uploaded.handle',
            event: $event,
        );

        // New AppointmentWithAttachment that will contain the original Appointment object with the attachment.
        $object = $event->getObject();
        $this->appointmentAttachmentFactory->saveAttachment($object, $appointment);
    }
}
