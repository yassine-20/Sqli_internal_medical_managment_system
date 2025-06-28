<?php

namespace App\Tests\Service;

use App\Service\AppointmentService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class AppointmentServiceTest extends TestCase
{
    private $router;
    private $uriSigner;
    private AppointmentService $service;

    protected function setUp(): void
    {
        $this->router = $this->createMock(UrlGeneratorInterface::class);
        $this->router->method('generate')
            ->willReturn('http://localhost/appointment/confirm/1?expires=1234567890');

        // testing secret
        $this->uriSigner = new UriSigner('test_secret');

        $this->service = new AppointmentService($this->router, $this->uriSigner);
    }

    public function testGenerateConfirmationLinkContainsSignature()
    {
        $appointmentId = 1;

        $link = $this->service->generateConfirmationLink($appointmentId);

        // Checking for the _hash parameter
        $this->assertStringContainsString('_hash=', $link);

        // Checking if the signature is valid
        $this->assertTrue($this->uriSigner->check($link));
    }
}
