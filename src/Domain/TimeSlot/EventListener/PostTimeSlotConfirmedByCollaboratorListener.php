<?php

namespace App\Domain\TimeSlot\EventListener;

use App\Domain\TimeSlot\Command\CleanUnconfirmedTimeSlotsCommand;
use App\Domain\TimeSlot\Command\ConfirmTimeSlotCommandInterface;
use App\Domain\TimeSlot\Command\Handler\ConfirmTimeSlotCommandHandlerInterface;
use App\Domain\TimeSlot\Command\Handler\DefaultConfirmCommandHandler;
use App\Domain\TimeSlot\Event\PostTimeSlotConfirmedEvent;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class PostTimeSlotConfirmedByCollaboratorListener
{
    public function __construct(
        #[Autowire(service: DefaultConfirmCommandHandler::class)]
        private ConfirmTimeSlotCommandHandlerInterface $commandHandler,

        #[Autowire(service: CleanUnconfirmedTimeSlotsCommand::class)]
        private ConfirmTimeSlotCommandInterface $cleanCommand,
    ) {
    }

    #[AsEventListener(priority: 100, event: 'app.invitation.event.after_confirm_by_collaborator')]
    public function cleanOtherUnconfirmedSlots(
        PostTimeSlotConfirmedEvent $event,
    ): void {
        $timeSlot = $event->getTimeSlot();

        if (true !== $timeSlot->isConfirmedByCollaborator() || true === $timeSlot->isConfirmedByDoctor()) {
            return;
        }

        // call cleaning
        $this->commandHandler->handle($this->cleanCommand, $timeSlot);
    }
}
