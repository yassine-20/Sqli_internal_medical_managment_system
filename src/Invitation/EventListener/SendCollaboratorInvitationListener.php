<?php

namespace App\Invitation\EventListener;

use App\Invitation\Event\CollaboratorInvitationEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SendCollaboratorInvitationListener
{
    public function __construct(
        private UrlGeneratorInterface $router,
        private Mailer $mailer,
        private UriSigner $uriSigner,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
        #[Autowire(env: 'SIGNED_URL_EXPIRATION')] private string $urlExpiration,
    ) {
    }

    public function __invoke(CollaboratorInvitationEvent $event): void
    {
        $invitation = $event->getInvitation();
        $collaboratorName = $event->getCollaboratorName();

        // Generate confirmation URL
        $url = $this->router->generate(
            'confirmation_pages',
            ['id' => $invitation->id],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        // Sign the URL with expiration
        $signedUrl = $this->uriSigner->sign(
            $url,
            new \DateTimeImmutable($this->urlExpiration)
        );

        // Send email to collaborator
        $this->mailer->send(
            from: $this->companyEmail,
            to: $invitation->collabEmail,
            subject: 'Confirmation de date de visite',
            htmlToRender: 'emails/pick_time.html.twig',
            context: [
                'displayName' => $collaboratorName,
                'pick_time_url' => $signedUrl,
            ]
        );
    }
}
