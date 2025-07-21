<?php

namespace App\Domain\Invitation\EventListener;

use App\Domain\Invitation\Event\InvitationCreatedEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SendCollaboratorInvitationListener
{
    public function __construct(
        private Mailer $mailer,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
        private UrlGeneratorInterface $router,
    ) {
    }

    #[AsEventListener(priority: 50, event: 'app.event.collaborator.confirmation')]
    public function sendConfirmationUrl(InvitationCreatedEvent $event): void
    {
        $invitation = $event->getInvitation();

        $this->mailer->send(
            from: $this->companyEmail,
            to: $invitation->collaborator->mail,
            subject: 'Confirmation de date de visite',
            htmlToRender: 'emails/pick_time.html.twig',
            context: [
                'displayName' => $invitation->collaborator->displayName,
                'pick_time_url' => $invitation->confirmationUrl ?? $this->router->generate(
                    'confirmation_pages',
                    ['id' => $invitation->identifier],
                    UrlGeneratorInterface::ABSOLUTE_URL
                ),
            ]
        );
    }
}
