<?php

declare(strict_types=1);

namespace App\Appointment\Confirmation\Handler;

use App\DTO\Appointment as AppointmentDTO;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final readonly class ConfirmationHandler
{
    public function __construct(
        private UrlGeneratorInterface $router,
        private UriSigner $uriSigner,
    ) {
    }

    public function generateConfirmationLink(AppointmentDTO $appointment): string
    {
        $url = $this->router->generate('app.appointment.confirm', [
            'appoinement' => $appointment->identifier,
        ], UrlGeneratorInterface::ABSOLUTE_URL);

        return $this->uriSigner->sign($url, (new \DateTime('+24 hours'))->getTimestamp());
    }
}
