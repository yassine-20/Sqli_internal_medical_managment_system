<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class AppointmentService
{
    public function __construct(
        private readonly UrlGeneratorInterface $router,
        private readonly UriSigner $uriSigner,
    ) {
    }

    public function generateConfirmationLink(int $appointmentId): string
    {
        $url = $this->router->generate('app.appointment.confirm', [
            'appointmentId' => $appointmentId,
        ], UrlGeneratorInterface::ABSOLUTE_URL);

        return $this->uriSigner->sign($url, (new \DateTime('+24 hours'))->getTimestamp());
    }
}
