<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\Command;

use App\Domain\TimeSlot\Event\PostTimeSlotConfirmedEvent;
use App\Domain\TimeSlot\Event\PreTimeSlotConfirmedEvent;
use App\Domain\TimeSlot\Event\TimeSlotFullyConfirmedEvent;
use App\Entity\TimeSlot;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final readonly class ApproveTimeSlotCommand implements ConfirmTimeSlotCommandInterface
{
    public function __construct(
        private EventDispatcherInterface $eventDispatcher,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function execute(TimeSlot $timeSlot): void
    {
        // TODO: dispatch Event here before confirming the time slot by the doctor
        $preTimeslotConfirmationEvent = new PreTimeSlotConfirmedEvent($timeSlot);
        $this->eventDispatcher->dispatch(
            $preTimeslotConfirmationEvent,
            'app.invitation.event.before_approve',
        );

        $timeSlot = $preTimeslotConfirmationEvent->getTimeSlot();
        $this->entityManager->flush();

        // TODO: dispatch Event here after confirming the time slot by the doctor
        $postTimeslotConfirmationEvent = new PostTimeSlotConfirmedEvent($timeSlot);
        $this->eventDispatcher->dispatch(
            $postTimeslotConfirmationEvent,
            'app.invitation.event.after_approve',
        );

        if ($timeSlot->isConfirmedByDoctor() && $timeSlot->isConfirmedByCollaborator()) {
            // TODO: dispatch Event here to notify that the timeslot is confirmed by the doctor and the collaborator
            $timeSlotFullyConfirmedEvent = new TimeSlotFullyConfirmedEvent($timeSlot);
            $this->eventDispatcher->dispatch(
                $timeSlotFullyConfirmedEvent,
                'app.event.timeslot_full_confirmation'
            );
        }
    }
}
