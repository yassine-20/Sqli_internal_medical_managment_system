<?php

namespace App\Invitation\EventListener;

use App\Invitation\Event\VisitFullyConfirmedEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class SendRHConfirmationListener
{
    public function __construct(
        private Mailer $mailer,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
        #[Autowire(env: 'DAILY_RDV_RECIPIENTS')] private string $rhEmails,
    ) {
    }

    public function __invoke(VisitFullyConfirmedEvent $event): void
    {
        $invitation = $event->getInvitation();
        $collaboratorName = $event->getCollaboratorName();
        $doctorName = $event->getDoctorName();

        // Get first RH email from comma-separated list
        $rhEmail = explode(',', $this->rhEmails)[0];

        // Send confirmation email to RH
        $this->mailer->send(
            from: $this->companyEmail,
            to: $rhEmail,
            subject: "La date ({$invitation->selectedSlot}) est confirmé par le collaborateur {$collaboratorName} et le docteur {$doctorName} !",
            htmlToRender: 'emails/Rh_alert_confirmation.html.twig',
            context: [
                'collabName' => $collaboratorName,
                'DocName' => $doctorName,
                'slot' => $invitation->selectedSlot,
            ]
        );
    }
}
