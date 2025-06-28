<?php

namespace App\Tests\Command;

use App\Command\GenerateLinkCommand;
use App\Service\AppointmentService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class GenerateLinkCommandTest extends TestCase
{
    private $appointmentService;

    protected function setUp(): void
    {
        $router = $this->createMock(UrlGeneratorInterface::class);
        $router->method('generate')
            ->willReturn('http://localhost/appointment/confirm/1?expires=1234567890');

        $uriSigner = new UriSigner('test_secret');

        $this->appointmentService = new AppointmentService($router, $uriSigner);
    }

    public function testExecuteOutputsLink()
    {
        $command = new GenerateLinkCommand($this->appointmentService);
        $commandTester = new CommandTester($command);

        $commandTester->execute([]);

        $output = $commandTester->getDisplay();

        $this->assertStringContainsString('http://localhost/appointment/confirm/1', $output);
        $this->assertStringContainsString('_hash=', $output);  // Check for the hash
    }
}
