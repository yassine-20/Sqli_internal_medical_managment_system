<?php

namespace App\Domain\TimeSlot\EventListener;

use App\Domain\TimeSlot\Command\CleanUnconfirmedTimeSlotsCommand;
use App\Domain\TimeSlot\Command\ConfirmTimeSlotCommandInterface;
use App\Domain\TimeSlot\Command\Handler\ConfirmTimeSlotCommandHandlerInterface;
use App\Domain\TimeSlot\Command\Handler\DefaultConfirmCommandHandler;
use App\Domain\TimeSlot\Event\PostTimeSlotConfirmedEvent;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

class PostTimeSlotConfirmedByCollaboratorListener
{
    public function __construct(
        #[Autowire(service: DefaultConfirmCommandHandler::class)]
        private readonly ConfirmTimeSlotCommandHandlerInterface $commandHandler,

        #[Autowire(service: CleanUnconfirmedTimeSlotsCommand::class)]
        private readonly ConfirmTimeSlotCommandInterface $command
    ) {}


    #[AsEventListener(priority: 100, event: 'app.invitation.event.after_confirm_by_collab')]
    public function CleanOtherUnconfirmedSlots(
        PostTimeSlotConfirmedEvent $event,
    ): void {
        $timeSlot = $event->getTimeSlot();

        // call cleaning
        $this->commandHandler->handle($this->command, $timeSlot);
    }
}
