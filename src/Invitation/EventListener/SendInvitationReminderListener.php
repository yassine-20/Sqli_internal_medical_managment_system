<?php

namespace App\Invitation\EventListener;

use App\Invitation\Event\InvitationReminderEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SendInvitationReminderListener
{
    public function __construct(
        private Mailer $mailer,
        private UrlGeneratorInterface $router,
        private UriSigner $uriSigner,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
        #[Autowire(env: 'SIGNED_URL_EXPIRATION')] private string $urlExpiration,
    ) {
    }

    public function __invoke(InvitationReminderEvent $event): void
    {
        $invitation = $event->getInvitation();
        $reminderType = $event->getReminderType();
        $collaboratorName = $event->getCollaboratorName();
        $doctorName = $event->getDoctorName();

        $signedUrl = null;
        $to = '';
        $subject = '';
        $template = '';
        $context = [];

        if (InvitationReminderEvent::TYPE_COLLABORATOR === $reminderType) {
            $to = $invitation->collabEmail;
            $subject = 'Rappel: Confirmation de date de visite';
            $template = 'emails/collaborator_reminder.html.twig';

            $url = $this->router->generate(
                'confirmation_pages',
                ['id' => $invitation->id],
                UrlGeneratorInterface::ABSOLUTE_URL
            );
            $signedUrl = $this->uriSigner->sign($url, new \DateTimeImmutable($this->urlExpiration));

            $context = [
                'displayName' => $collaboratorName,
                'pick_time_url' => $signedUrl,
                'invitationId' => $invitation->id,
            ];
        } elseif (InvitationReminderEvent::TYPE_DOCTOR === $reminderType) {
            $to = $invitation->docEmail;
            $subject = 'Rappel: Confirmation de date de visite de collaborateur !';
            $template = 'emails/doctor_reminder.html.twig';

            $url = $this->router->generate(
                'doc_confirmation_pages',
                [
                    'id' => $invitation->id,
                    'slot' => $invitation->selectedSlot,
                    'collabName' => $collaboratorName,
                ],
                UrlGeneratorInterface::ABSOLUTE_URL
            );
            $signedUrl = $this->uriSigner->sign($url, new \DateTimeImmutable($this->urlExpiration));

            $context = [
                'confirmUrl' => $signedUrl,
                'slot' => $invitation->selectedSlot,
                'collabName' => $collaboratorName,
                'doctorName' => $doctorName,
                'invitationId' => $invitation->id,
            ];
        }

        if ($to && $template) {
            $this->mailer->send(
                from: $this->companyEmail,
                to: $to,
                subject: $subject,
                htmlToRender: $template,
                context: $context
            );
        }
    }
}
