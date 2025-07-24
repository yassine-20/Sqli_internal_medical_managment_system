<?php

namespace App\Domain\Invitation\Query\Handler;

use App\Domain\Invitation\Command\Handler\SendReminderCommandHandler;
use App\Domain\Invitation\Command\Handler\SendReminderCommandHandlerInterface;
use App\Domain\Invitation\Command\SendReminderCommand;
use App\Domain\Invitation\Command\SendReminderCommandInterface;
use App\Domain\Invitation\Query\GetTimeSlotByInvitationIdQuery;
use App\Entity\TimeSlot;
use App\Repository\TimeSlotRepository;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class GetTimeSlotByInvitationIdHandler implements GetTimeSlotByInvitationIdInterface
{
    public function __construct(
        private TimeSlotRepository $timeSlotRepository,
        #[Autowire(service: SendReminderCommand::class)] private SendReminderCommandInterface $sendReminderCommand,
        #[Autowire(service: SendReminderCommandHandler::class)] private SendReminderCommandHandlerInterface $sendReminderCommandHandler,
    ) {
    }

    //    public function handle(GetTimeSlotByInvitationIdQuery $query): ?TimeSlot
    //    {
    //        return $this->timeSlotRepository->findByInvitationId(
    //            $query->getId()
    //        );
    //    }

    public function handleMultipleInvitations(GetTimeSlotByInvitationIdQuery $query): void
    {
        foreach ($query->getInvitations() as $invitation) {
            $query->getOutput()->writeln(sprintf('Sending %s reminder for Invitation ID: %d', $query->getReminderType(), $invitation->getId()));

            $timeSlot = $this->timeSlotRepository->findByInvitationId(
                $invitation->getId()
            );

            $this->sendReminderCommandHandler->handler(
                $this->sendReminderCommand,
                $timeSlot,
                $query->getReminderType()
            );
        }
    }
}
