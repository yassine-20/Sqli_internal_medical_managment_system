<?php

namespace App\Domain\Invitation\EventListener;

use App\Domain\Invitation\Event\InvitationReminderEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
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

    #[AsEventListener(priority: 100, event: 'app.invitation.event.send_invite')]
    public function __invoke(InvitationReminderEvent $event): void
    {

        $invitation = $event->getInvitation();
        $timeSlot = $event->getSelectedTimeSlot();
        $reminderType = $event->getReminderType();

        $signedUrl = null;
        $to = '';
        $subject = '';
        $template = '';
        $context = [];

        if (InvitationReminderEvent::TYPE_COLLABORATOR == $reminderType) {

            $to = $invitation->collaborator->mail;
            $subject = 'Rappel: Confirmation de date de visite';
            $template = 'emails/collaborator_reminder.html.twig';

            $url = $this->router->generate(
                'confirmation_pages',
                ['id' => $invitation->identifier],
                UrlGeneratorInterface::ABSOLUTE_URL
            );
            $signedUrl = $this->uriSigner->sign($url, new \DateTimeImmutable($this->urlExpiration));

            $context = [
                'displayName' => $invitation->collaborator->displayName,
                'pick_time_url' => $signedUrl,
                'invitationId' => $invitation->identifier,
            ];

        } elseif (InvitationReminderEvent::TYPE_DOCTOR == $reminderType) {


            $to = $invitation->doctor->mail;
            $subject = 'Rappel: Confirmation de date de visite de collaborateur !';
            $template = 'emails/doctor_reminder.html.twig';

            $url = $this->router->generate(
                'doc_confirmation_pages',
                [
                    'id' => $invitation->identifier,
                    'slot' => $timeSlot->identifier,
                    'collabName' => $invitation->collaborator->displayName,
                ],
                UrlGeneratorInterface::ABSOLUTE_URL
            );

            $signedUrl = $this->uriSigner->sign($url, new \DateTimeImmutable($this->urlExpiration));

            $context = [
                'confirmUrl' => $signedUrl,
                'slot' => \sprintf(
                    "Le %s du %s jusqu'à %s",
                    $timeSlot->selectDay->format('d/m/Y'),
                    $timeSlot->startTime->format('H:i'),
                    $timeSlot->endTime->format('H:i'),
                ),
                'collabName' => $invitation->collaborator->displayName,
                'doctorName' => $invitation->doctor->displayName,
                'invitationId' => $invitation->identifier,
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
