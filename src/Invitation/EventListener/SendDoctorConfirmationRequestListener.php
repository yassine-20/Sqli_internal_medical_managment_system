<?php

namespace App\Invitation\EventListener;

use App\Invitation\Event\DoctorConfirmationRequestEvent;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SendDoctorConfirmationRequestListener
{
    public function __construct(
        private UrlGeneratorInterface $router,
        private Mailer $mailer,
        private UriSigner $uriSigner,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
        #[Autowire(env: 'SIGNED_URL_EXPIRATION')] private string $urlExpiration,
    ) {
    }

    public function __invoke(DoctorConfirmationRequestEvent $event): void
    {
        $invitation = $event->getInvitation();
        $collaboratorName = $event->getCollaboratorName();

        // Generate doctor confirmation URL
        $url = $this->router->generate(
            'doc_confirmation_pages',
            [
                'id' => $invitation->id,
                'slot' => $invitation->selectedSlot,
                'collabName' => $collaboratorName,
            ],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        // Sign the URL with expiration
        $signedUrl = $this->uriSigner->sign(
            $url,
            new \DateTimeImmutable($this->urlExpiration)
        );

        // Send email to doctor
        $this->mailer->send(
            from: $this->companyEmail,
            to: $invitation->docEmail,
            subject: 'Confirmation de date de visite de collaborateur !',
            htmlToRender: 'emails/doc_confirm.html.twig',
            context: [
                'confirmUrl' => $signedUrl,
                'slot' => $invitation->selectedSlot,
                'collabName' => $collaboratorName,
            ]
        );
    }
}
