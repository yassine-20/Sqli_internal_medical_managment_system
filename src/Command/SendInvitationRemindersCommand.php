<?php

namespace App\Command;

use App\Domain\Invitation\Event\InvitationCreatedEvent;
use App\Domain\Invitation\Query\Reminder\CollaboratorPendingInvitationsQuery;
use App\Domain\Invitation\Query\Reminder\Handler\GetUnconfirmedInvitationsHandler;
use App\Domain\Invitation\Query\Reminder\Handler\GetUnconfirmedInvitationsHandlerInterface;
use App\DTO\Invitation as InvitationDTO;
use App\Entity\Invitation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

#[AsCommand(
    name: 'app:send-invitation-reminders',
    description: 'Sends reminders for pending medical invitations.'
)]
class SendInvitationRemindersCommand extends Command
{
    private GetUnconfirmedInvitationsHandlerInterface $invitationHandler;

    public function __construct(
        #[Autowire(service: GetUnconfirmedInvitationsHandler::class)] GetUnconfirmedInvitationsHandlerInterface $invitationHandler,
        #[Autowire(env: 'REMINDER_INTERVAL_HOURS')] private string $reminder_interval_hours,
        private EntityManagerInterface $entityManager,
        private ObjectMapperInterface $objectMapper,
        private EventDispatcherInterface $dispatcher,
    ) {
        parent::__construct();
        $this->invitationHandler = $invitationHandler;

        // time passed for invitation before sending reminder
        $this->reminder_interval_hours = 1 / 60; // TODO : Remove this line, just for testing (to make reminder logic send in 1mn without confirmation) !!!!!!!!
    }

    /**
     * @throws \DateMalformedStringException
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $now = new \DateTimeImmutable();
        $reminderInterval = $now->modify(sprintf('-%d hours', $this->reminder_interval_hours));

        /** @var Invitation[] $collaboratorPendingInvitations */
        $collaboratorPendingInvitations = $this->invitationHandler
            ->handle(new CollaboratorPendingInvitationsQuery(limitDate: new \DateTime('now')));
        $this->doProcessRemindersForCollaborators($collaboratorPendingInvitations);

        // @TODO: we need to find a way to notify doctors. we removed temporarly the control of the doctor.
        // @TODO: we need to add reminder date for both collaborator and doctor.

        return Command::SUCCESS;
    }

    private function doProcessRemindersForCollaborators(array $collaboratorPendingInvitations): void
    {
        $mustPersist = false;

        foreach ($collaboratorPendingInvitations as $collaboratorPendingInvitation) {
            /** @var InvitationDTO $invitationOutputObject */
            $invitationOutputObject = $this->objectMapper->map($collaboratorPendingInvitation);

            $event = new InvitationCreatedEvent($invitationOutputObject);
            $this->dispatcher->dispatch(
                event: $event,
                eventName: 'app.event.collaborator.confirmation',
            );

            $invitation = $event->getInvitation();
            $collaboratorPendingInvitation->setLastReminderSentAt($invitation->lastReminderSentAt);
            $mustPersist = true;
        }

        if (true === $mustPersist) {
            $this->entityManager->flush();
        }
    }
}
