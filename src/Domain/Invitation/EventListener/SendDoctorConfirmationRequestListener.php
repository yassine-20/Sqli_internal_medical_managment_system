<?php

namespace App\Domain\Invitation\EventListener;

use App\Domain\Invitation\Event\TimeSlotCreatedEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

class SendDoctorConfirmationRequestListener
{
    public function __construct(
        private Mailer $mailer,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
    ) {
    }

    #[AsEventListener(priority: 50, event: 'app.event.doctor.confirmation')]
    public function sendNotificationToDoctor(TimeSlotCreatedEvent $event): void
    {
        $timeSlot = $event->getSelectedTimeSlot();

        $invitation = $event->getInvitation();

        // Send email to doctor
        $this->mailer->send(
            from: $this->companyEmail,
            to: $invitation->doctor->mail,
            subject: 'Confirmation de date de visite de collaborateur !',
            htmlToRender: 'emails/doc_confirm.html.twig',
            context: [
                'confirmUrl' => $invitation->confirmationUrl,
                'slot' => \sprintf(
                    "Le %s du %s jusqu'à %s",
                    $timeSlot->selectDay->format('d/m/Y'),
                    $timeSlot->startTime->format('H:i'),
                    $timeSlot->endTime->format('H:i'),
                ),
                'collabName' => $invitation->collaborator->displayName,
            ]
        );
    }
}
