<?php

namespace App\Invitation\EventListener;

use App\Invitation\Event\DoctorDeclinedEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class HandleDoctorDeclineListener
{
    public function __construct(
        private Mailer $mailer,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
        #[Autowire(env: 'DAILY_RDV_RECIPIENTS')] private string $rhEmails,
    ) {
    }

    public function __invoke(DoctorDeclinedEvent $event): void
    {
        $invitation = $event->getInvitation();
        $collaboratorName = $event->getCollaboratorName();
        $doctorName = $event->getDoctorName();
        $declineReason = $event->getDeclineReason();

        // Get first RH email from comma-separated list
        $rhEmail = explode(',', $this->rhEmails)[0];

        // Send decline notification to RH
        $this->mailer->send(
            from: $this->companyEmail,
            to: $rhEmail,
            subject: "Visite médicale refusée - {$collaboratorName} et Dr. {$doctorName}",
            htmlToRender: 'emails/doctor_declined.html.twig',
            context: [
                'collabName' => $collaboratorName,
                'doctorName' => $doctorName,
                'slot' => $invitation->selectedSlot,
                'declineReason' => $declineReason ?? 'Aucune raison fournie',
                'invitationId' => $invitation->id,
            ]
        );
    }
}
