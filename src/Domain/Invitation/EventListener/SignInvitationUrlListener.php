<?php

declare(strict_types=1);

namespace App\Domain\Invitation\EventListener;

use App\Domain\Invitation\Event\InvitationCreatedEvent;
use App\Domain\Invitation\Event\TimeSlotCreatedEvent;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SignInvitationUrlListener
{
    public function __construct(
        private UrlGeneratorInterface $router,
        private UriSigner $uriSigner,
        #[Autowire(env: 'SIGNED_URL_EXPIRATION')] private string $urlExpiration,
    ) {
    }

    #[AsEventListener(priority: 200, event: 'app.event.collaborator.confirmation')]
    public function setReminderSent(InvitationCreatedEvent $event): void
    {
        $invitation = $event->getInvitation();
        $invitation->lastReminderSentAt = new \DateTimeImmutable('now');
        $event->setInvitation($invitation);
    }

    #[AsEventListener(priority: 100, event: 'app.event.collaborator.confirmation')]
    public function signCollaboratorInvitationConfirmationUrl(InvitationCreatedEvent $event): void
    {
        $invitation = $event->getInvitation();

        $url = $this->router->generate(
            'confirmation_pages',
            ['id' => $invitation->identifier],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        $signedUrl = $this->uriSigner->sign($url, new \DateTimeImmutable($this->urlExpiration));

        $invitation->confirmationUrl = $signedUrl;

        $event->setInvitation($invitation);
    }

    /**
     * @throws \DateMalformedStringException
     */
    #[AsEventListener(priority: 100, event: 'app.event.doctor.confirmation')]
    public function signDoctorInvitationConfirmationUrl(TimeSlotCreatedEvent $event): void
    {
        $invitation = $event->getInvitation();

        // this should be defined when the doctor is invited to confirm.
        // if it is null, this listener should not know what to do.
        $timeSlot = $event->getSelectedTimeSlot();

        $url = $this->router->generate(
            'doc_confirmation_pages',
            [
                'id' => $invitation->identifier,
                'slot' => $timeSlot->identifier,
            ],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        $signedUrl = $this->uriSigner->sign($url, new \DateTimeImmutable($this->urlExpiration));

        $invitation->confirmationUrl = $signedUrl;

        $event->setInvitation($invitation);
    }
}
