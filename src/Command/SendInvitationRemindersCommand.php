<?php

namespace App\Command;

use App\Invitation\Event\InvitationReminderEvent;
use App\Invitation\Query\GetUnconfirmedInvitationsQuery;
use App\Invitation\Query\Handler\GetUnconfirmedInvitationsHandler;
use App\Invitation\Query\Handler\GetUnconfirmedInvitationsHandlerInterface;
use App\Mapper\InvitationMapper;
use Doctrine\ORM\EntityManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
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
    // time passed for invitation before sending reminder
    // private const REMINDER_INTERVAL_HOURS = 1/60; // NOTE : testing

    private GetUnconfirmedInvitationsHandlerInterface $handler;

    public function __construct(
        #[Autowire(service: GetUnconfirmedInvitationsHandler::class)] GetUnconfirmedInvitationsHandlerInterface $handler,
        private EntityManagerInterface $entityManager,
        private EventDispatcherInterface $eventDispatcher,
        private InvitationMapper $invitationMapper,
        #[Autowire(env: 'REMINDER_INTERVAL_HOURS')] private string $reminder_interval_hours,
    ) {
        parent::__construct();
        $this->handler = $handler;
        $this->reminder_interval_hours = 1 / 60; // TODO : Remove this line, just for testing !!!!!!!!
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $now = new \DateTimeImmutable();
        $reminderInterval = $now->modify(sprintf('-%d hours', $this->reminder_interval_hours));

        // findd invitations pending collaborator confirmation
        $collaboratorPendingInvitations = $this->handler->handle(
            new GetUnconfirmedInvitationsQuery(
                InvitationReminderEvent::TYPE_COLLABORATOR,
                $reminderInterval)
        );

        foreach ($collaboratorPendingInvitations as $invitation) {
            $output->writeln(sprintf('Sending collaborator reminder for Invitation ID: %d', $invitation->getId()));
            $invitationDto = $this->invitationMapper->toDTO($invitation);

            $event = new InvitationReminderEvent($invitationDto, InvitationReminderEvent::TYPE_COLLABORATOR);
            $this->eventDispatcher->dispatch($event);

            // updating lastReminderSentAt to prevent immediate re-sending
            $invitation->setLastReminderSentAt($now);
            $this->entityManager->persist($invitation);
        }

        // find invitations pending doctor confirmation
        $doctorPendingInvitations = $this->handler->handle(
            new GetUnconfirmedInvitationsQuery(
                InvitationReminderEvent::TYPE_DOCTOR,
                $reminderInterval)
        );

        foreach ($doctorPendingInvitations as $invitation) {
            $output->writeln(sprintf('Sending doctor reminder for Invitation ID: %d', $invitation->getId()));
            $invitationDto = $this->invitationMapper->toDTO($invitation);

            $event = new InvitationReminderEvent($invitationDto, InvitationReminderEvent::TYPE_DOCTOR);
            $this->eventDispatcher->dispatch($event);

            // Update lastReminderSentAt
            $invitation->setLastReminderSentAt($now);
            $this->entityManager->persist($invitation);
        }

        $this->entityManager->flush();

        $output->writeln('Reminder process completed.');

        return Command::SUCCESS;
    }
}
