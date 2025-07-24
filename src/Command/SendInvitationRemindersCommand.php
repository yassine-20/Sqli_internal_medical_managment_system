<?php

namespace App\Command;

use App\Domain\Invitation\Event\InvitationReminderEvent;
use App\Domain\Invitation\Query\GetTimeSlotByInvitationIdQuery;
use App\Domain\Invitation\Query\GetUnconfirmedInvitationsQuery;
use App\Domain\Invitation\Query\Handler\GetTimeSlotByInvitationIdHandler;
use App\Domain\Invitation\Query\Handler\GetTimeSlotByInvitationIdInterface;
use App\Domain\Invitation\Query\Handler\GetUnconfirmedInvitationsHandler;
use App\Domain\Invitation\Query\Handler\GetUnconfirmedInvitationsHandlerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(
    name: 'app:send-invitation-reminders',
    description: 'Sends reminders for pending medical invitations.'
)]
class SendInvitationRemindersCommand extends Command
{
    private GetUnconfirmedInvitationsHandlerInterface $invitationHandler;
    private GetTimeSlotByInvitationIdInterface $timeSlotHandler;

    public function __construct(
        #[Autowire(service: GetUnconfirmedInvitationsHandler::class)] GetUnconfirmedInvitationsHandlerInterface $invitationHandler,
        #[Autowire(service: GetTimeSlotByInvitationIdHandler::class)] GetTimeSlotByInvitationIdInterface $timeSlotHandler,
        private readonly EntityManagerInterface $entityManager,
        #[Autowire(env: 'REMINDER_INTERVAL_HOURS')] private string $reminder_interval_hours,
    ) {
        parent::__construct();
        $this->invitationHandler = $invitationHandler;
        $this->timeSlotHandler = $timeSlotHandler;

        // time passed for invitation before sending reminder
        $this->reminder_interval_hours = 1 / 60; // TODO : Remove this line, just for testing (to make reminder logic send in 1mn without confirmation) !!!!!!!!
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $now = new \DateTimeImmutable();
        $reminderInterval = $now->modify(sprintf('-%d hours', $this->reminder_interval_hours));

        // findd invitations pending collaborator confirmation
        $collaboratorPendingInvitations = $this->invitationHandler->handle(
            new GetUnconfirmedInvitationsQuery(
                InvitationReminderEvent::TYPE_COLLABORATOR,
                $reminderInterval)
        );

        $this->timeSlotHandler->handleMultipleInvitations(
            new GetTimeSlotByInvitationIdQuery(
                $collaboratorPendingInvitations,
                InvitationReminderEvent::TYPE_COLLABORATOR,
                $output
            ),
        );

        // ==========================================================================
        // find invitations pending doctor confirmation
        $doctorPendingInvitations = $this->invitationHandler->handle(
            new GetUnconfirmedInvitationsQuery(
                InvitationReminderEvent::TYPE_DOCTOR,
                $reminderInterval)
        );

        $this->timeSlotHandler->handleMultipleInvitations(
            new GetTimeSlotByInvitationIdQuery(
                $doctorPendingInvitations,
                InvitationReminderEvent::TYPE_DOCTOR,
                $output
            ),
        );

        $this->entityManager->flush();

        $output->writeln('Reminder process completed.');

        return Command::SUCCESS;
    }
}
