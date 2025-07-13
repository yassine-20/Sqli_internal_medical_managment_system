<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Event\PostInvitationPlacedEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class SendInvitationAfterPersistListener
{
    public function __construct(
        private Mailer $mailer,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $fromEmail,
    ) {
    }

    public function __invoke(PostInvitationPlacedEvent $event): void
    {
        $invitation = $event->getInvitation();

        $this->mailer->send(
            from: $this->fromEmail,
            to: $invitation->toAddress,
            subject: 'Confirmation de date de visite',
            htmlToRender: 'emails/pick_time.html.twig',
            context: [
                'displayName' => 'Issam KHADIRI',
                'pick_time_url' => $invitation->signedUrl,
            ]
        );
    }
}
