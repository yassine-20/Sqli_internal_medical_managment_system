<?php

namespace Tests\Command;

use App\Command\GenerateLinkCommand;
use App\Service\AppointmentService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class GenerateLinkCommandTest extends TestCase
{
    public function provideTestData(): array
    {
        return [
            ['http://localhost/appointment/confirm/1?_expiration=2025-06-30T12:41:00+01:00', 1],
            ['http://localhost/appointment/confirm/2?_expiration=2025-06-30T12:42:00+01:00', 2],
        ];
    }

    /**
     * @dataProvider provideTestData
     */
    public function testExecute(string $expectedUrl, int $appointmentId): void
    {
        $appointmentService = $this->createMock(AppointmentService::class);
        $appointmentService->method('generateConfirmationLink')
            ->with($appointmentId)
            ->willReturn($expectedUrl);

        $command = new GenerateLinkCommand($appointmentService);
        $commandTester = new CommandTester($command);
        $commandTester->execute(['appointmentId' => $appointmentId]);

        $output = $commandTester->getDisplay();
        $this->assertStringContainsString($expectedUrl, $output);
        $this->assertEquals(0, $commandTester->getStatusCode());
    }
}