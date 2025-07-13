<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Event\PreInvitationPlacedEvent;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class CreateInvitationSignedUriListener
{
    public function __construct(
        private UriSigner $signer,
        private UrlGeneratorInterface $router,
    ) {
    }

    public function __invoke(PreInvitationPlacedEvent $event): void
    {
        $invitationObject = $event->getInvitation();

        $url = $this->router->generate(
            'confirmation_pages',
            [
                'token' => 'not important',
            ],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        $signedUrl = $this->signer->sign($url);

        $invitationObject->signedUrl = $signedUrl;

        $event->setInvitation($invitationObject);
    }
}
