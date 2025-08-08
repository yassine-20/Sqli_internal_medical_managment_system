<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\EventListener;

use App\Appointment\Factory\DefaultFromInvitationToAppointmentFactory;
use App\Domain\Invitation\Command\Handler\DefaultInvitationCommandHandler;
use App\Domain\Invitation\Command\Handler\InvitationCommandHandlerInterface;
use App\Domain\Invitation\Command\MarkAsConfirmedInvitationCommand;
use App\Domain\TimeSlot\Event\TimeSlotFullyConfirmedEvent;
use App\DTO\ConfirmedTimeSlot;
use App\DTO\Invitation as InvitationDTO;
use App\Entity\TimeSlot;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class TimeslotFullConfirmationListener
{
    public function __construct(
        private Mailer $mailer,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
        #[Autowire(param: 'app.hr.recipients')] private array $destinations,
        private ObjectMapperInterface $objectMapper,
        private DefaultFromInvitationToAppointmentFactory $factory,
        #[Autowire(service: DefaultInvitationCommandHandler::class)]
        private InvitationCommandHandlerInterface $handler,
        private MarkAsConfirmedInvitationCommand $command,
    ) {
    }

    #[AsEventListener(priority: 50, event: 'app.event.timeslot_full_confirmation')]
    public function sendEmailToHrAfterFullConfirmation(TimeSlotFullyConfirmedEvent $event): void
    {
        $timeSlot = $event->getTimeSlot();
        $invitation = $timeSlot->getInvitation();

        /** @var ConfirmedTimeSlot $confirmedTimeSlot */
        $confirmedTimeSlot = $this->objectMapper->map($timeSlot, ConfirmedTimeSlot::class);

        /** @var InvitationDTO $confirmedInvitation */
        $confirmedInvitation = $this->objectMapper->map($invitation, InvitationDTO::class);

        // Send confirmation email to RH
        $this->mailer->send(
            from: $this->companyEmail,
            to: $this->destinations,
            subject: \sprintf(
                'La date (%s) est confirmé par le collaborateur {%s} et le docteur {%s} !',
                $confirmedTimeSlot->day->format('d/m/Y'),
                $confirmedInvitation->collaborator->displayName,
                $confirmedInvitation->doctor->displayName,
            ),
            htmlToRender: 'emails/Rh_alert_confirmation.html.twig',
            context: [
                'collabName' => $confirmedInvitation->collaborator->displayName,
                'DocName' => $confirmedInvitation->doctor->displayName,
                'slot' => \sprintf(
                    "Le %s  du %s jusqu'à %s",
                    $confirmedTimeSlot->day->format('d/m/Y'),
                    $confirmedTimeSlot->fromTime->format('H:i'),
                    $confirmedTimeSlot->toTime->format('H:i'),
                ),
            ]
        );
    }

    #[AsEventListener(priority: 100, event: 'app.event.timeslot_full_confirmation')]
    public function createAppointment(TimeSlotFullyConfirmedEvent $event): void
    {
        // since the timeslot is confirmed by both collaborator and doctor, we can transform a timeslot to appointment
        // we need to make sure first the both have confirmed it
        $timeSlot = $event->getTimeSlot();

        if (!$timeSlot->isConfirmedByCollaborator() || !$timeSlot->isConfirmedByDoctor()) {
            return;
        }

        $this->factory->save($timeSlot);
    }

    #[AsEventListener(priority: 25, event: 'app.event.timeslot_full_confirmation')]
    public function cleanUselessTimeslots(TimeSlotFullyConfirmedEvent $event): void
    {
        // @TODO to complete
        $invitation = $event->getInvitation();

        $timeslotsToClear = $invitation->getTimeSlots()->filter(fn (TimeSlot $item) => !(true === $item->isConfirmedByDoctor() && true === $item->isConfirmedByCollaborator()));
    }

    #[AsEventListener(priority: 75, event: 'app.event.timeslot_full_confirmation')]
    public function markInvitationAsFullyConfirmed(TimeSlotFullyConfirmedEvent $event): void
    {
        $timeslot = $event->getTimeSlot();

        if (true === $timeslot->isConfirmedByCollaborator() && true === $timeslot->isConfirmedByDoctor()) {
            $invitation = $event->getInvitation();
            $this->handler->handle($this->command, $invitation);
        }
    }
}
