<?php

namespace App\Tests\Command;

use App\Appointment\Query\Collection\Handler\GetAppointmentsByDateQueryHandler;
use App\Command\SendAppointmentReminderCommand;
use App\Mailer\Mailer;
use App\Repository\AppointmentRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SendAppointmentReminderCommandTest extends TestCase
{
    private $repositoryMock;
    private $mailerMock;
    private $handlerMock;
    private $commandTester;

    protected function setUp(): void
    {
        $this->repositoryMock = $this->createMock(AppointmentRepository::class);
        $this->mailerMock = $this->createMock(Mailer::class);
        $this->handlerMock = $this->createMock(GetAppointmentsByDateQueryHandler::class);

        $command = new SendAppointmentReminderCommand(
            $this->repositoryMock,
            $this->mailerMock,
            $this->handlerMock,
            'noreply@example.com'
        );

        $this->commandTester = new CommandTester($command);
    }

    public function testExecuteWithNoAppointments(): void
    {
        $this->handlerMock->method('handleByTime')->willReturn([]);

        $this->commandTester->execute([
            '--interval' => '+1day midnight',
        ]);

        $output = $this->commandTester->getDisplay();

        $this->assertStringContainsString('Aucun rendez-vous dans +1day midnight', $output);
        $this->assertEquals(0, $this->commandTester->getStatusCode());
    }

    public function testExecuteWithAppointments(): void
    {
        $appointment = (object) [
            'collaborator' => (object) [
                'mail' => 'user@example.com',
                'displayName' => 'John Doe',
            ],
            'doctor' => (object) [
                'displayName' => 'Dr. Smith',
            ],
            'visitDate' => new \DateTime('2025-07-20 10:00:00'),
        ];

        $this->handlerMock
            ->method('handleByTime')
            ->willReturn([$appointment]);

        $this->mailerMock
            ->expects($this->once())
            ->method('send')
            ->with(
                'noreply@example.com',
                'user@example.com',
                $this->stringContains('Rappel'),
                'emails/reminder_email.html.twig',
                $this->callback(function ($context) {
                    return isset($context['displayName'], $context['when'], $context['doctorName']);
                })
            );

        $this->commandTester->execute([
            '--interval' => '+1day midnight',
        ]);

        $output = $this->commandTester->getDisplay();
        $this->assertStringContainsString('Envoyé 1 rappel(s)', $output);
        $this->assertEquals(0, $this->commandTester->getStatusCode());
    }

    public function testExecuteWithInvalidIntervalStillWorks(): void
    {
        $this->handlerMock
            ->method('handleByTime')
            ->willReturn([]);

        $this->commandTester->execute([
            '--interval' => 'nonsense value',
        ]);

        $output = $this->commandTester->getDisplay();
        $this->assertStringContainsString('Aucun rendez-vous dans nonsense value', $output);
        $this->assertEquals(0, $this->commandTester->getStatusCode());
    }
}
