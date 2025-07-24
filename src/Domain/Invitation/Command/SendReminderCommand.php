<?php

namespace App\Domain\Invitation\Command;

use App\Domain\Invitation\Event\InvitationReminderEvent;
use App\DTO\Invitation as InvitationDTO;
use App\DTO\TimeSlot as TimeSlotDTO;
use App\Entity\Invitation;
use App\Entity\TimeSlot;
use Doctrine\ORM\EntityManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class SendReminderCommand implements SendReminderCommandInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EventDispatcherInterface $eventDispatcher,
        private ObjectMapperInterface $objectMapper,
    ) {
    }

    public function execute(TimeSlot $timeSlot, string $type): void
    {
        $now = new \DateTimeImmutable();

        $invitation = $timeSlot->getInvitation();

        $invitation->setLastReminderSentAt($now);
        $this->entityManager->persist($invitation);
        $this->doDispatchSendInvitationReminderEvent($timeSlot, $invitation, $type);
    }

    private function doDispatchSendInvitationReminderEvent(TimeSlot $timeSlot, Invitation $invitation, string $type): void
    {
        //        dd($timeSlot, $invitation, $type);

        /** @var TimeSlotDTO $selectedTimeSlot */
        $selectedTimeSlot = $this->objectMapper->map($timeSlot, TimeSlotDTO::class);

        /** @var InvitationDTO $invitationObject */
        $invitationObject = $this->objectMapper->map($invitation);

        $event = new InvitationReminderEvent($invitationObject, $selectedTimeSlot, $type);
        $this->eventDispatcher->dispatch(
            $event,
            'app.invitation.event.send_invite',
        );
    }
}
