<?php

namespace App\Service;

use App\Domain\Invitation\Event\InvitationCreatedEvent;
use App\Domain\Invitation\Event\TimeSlotCreatedEvent;
use App\DTO\Invitation as InvitationDTO;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class Reminder
{
    public function __construct(
        private readonly EventDispatcherInterface $dispatcher,
    ) {
    }

    public function remind(InvitationDTO $invitationDto): void
    {
        // Dispatch collaborator reminder
        $this->dispatcher->dispatch(
            new InvitationCreatedEvent($invitationDto),
            'app.event.collaborator.confirmation'
        );

        // Dispatch doctor reminders
        /*foreach ($invitationDto->getTimeSlots() as $timeSlotDto) {
            $this->dispatcher->dispatch(
                new TimeSlotCreatedEvent($invitationDto, $timeSlotDto),
                'app.event.doctor.confirmation'
            );
        }*/
    }
}
