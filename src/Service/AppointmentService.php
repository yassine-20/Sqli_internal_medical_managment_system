<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class AppointmentService
{
    private UrlGeneratorInterface $router;
    private UriSigner $uriSigner;

    public function __construct(UrlGeneratorInterface $router, UriSigner $uriSigner)
    {
        $this->router = $router;
        $this->uriSigner = $uriSigner;
    }

    public function generateConfirmationLink(int $appointmentId): string
    {
        $url = $this->router->generate('app.appointment.confirm', [
            'appointmentId' => $appointmentId,
            'expires' => time() + 86400,
        ], UrlGeneratorInterface::ABSOLUTE_URL);

        return $this->uriSigner->sign($url);
    }
}
