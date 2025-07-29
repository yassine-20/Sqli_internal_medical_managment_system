<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\Command;

use App\Domain\Invitation\Event\TimeSlotCreatedEvent;
use App\Domain\TimeSlot\Event\PostTimeSlotConfirmedEvent;
use App\DTO\Invitation as InvitationDTO;
use App\DTO\TimeSlot as TimeSlotDTO;
use App\Entity\TimeSlot;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class ConfirmTimeSlotByCollaboratorCommand implements ConfirmTimeSlotCommandInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EventDispatcherInterface $dispatcher,
        private ObjectMapperInterface $mapper,
    ) {
    }

    public function execute(TimeSlot $timeSlot): void
    {
        $timeSlot->setConfirmedByCollaborator(true);

        $event = new PostTimeSlotConfirmedEvent($timeSlot);
        $this->dispatcher->dispatch($event, 'app.invitation.event.after_confirm_by_collaborator');

        $this->entityManager->flush();

        $this->doDispatchDoctorConfirmationEvent($timeSlot);
    }

    private function doDispatchDoctorConfirmationEvent(TimeSlot $timeSlot): void
    {
        $invitation = $timeSlot->getInvitation();

        /** @var InvitationDTO $invitationDto */
        $invitationDto = $this->mapper->map($invitation, InvitationDTO::class);

        /** @var TimeSlotDTO $selectedTimeSlot */
        $selectedTimeSlot = $this->mapper->map($timeSlot, TimeSlotDTO::class);

        $signEvent = new TimeSlotCreatedEvent($invitationDto, $selectedTimeSlot);
        $this->dispatcher->dispatch($signEvent, 'app.event.doctor.confirmation');
    }
}
