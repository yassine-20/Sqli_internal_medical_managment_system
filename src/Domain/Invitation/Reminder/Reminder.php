<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Reminder;

use App\Domain\Invitation\Event\InvitationCreatedEvent;
use App\Domain\Invitation\Event\TimeSlotCreatedEvent;
use App\DTO\Invitation as InvitationDTO;
use App\Mapper\TimeSlotMapper;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class Reminder
{
    public function __construct(
        private EventDispatcherInterface $dispatcher,
        private TimeSlotMapper $timeSlotMapper,
    )
    {
    }

    public function remind(InvitationDTO $input): void
    {
        if (null === $input->collaboratorConfirmedAt) {
            // this event should be sent only when the collaborator did not confirm the invitation.
            $this->dispatcher->dispatch(
                event: new InvitationCreatedEvent($input),
                eventName: 'app.event.collaborator.confirmation',
            );

            return;
        }

        if (null === $input->doctorConfirmedAt) {
            /*$timeSlotDto = $this->timeSlotMapper->toDTO($timeSlot);
            $timeSlotDto = $this->timeSlotMapper->toDTO($timeSlot);
            $this->dispatcher->dispatch(
                event: new TimeSlotCreatedEvent($input, $timeSlotDto),
                eventName: 'app.event.doctor.confirmation',
            );*/

            return;
        }
    }
}
