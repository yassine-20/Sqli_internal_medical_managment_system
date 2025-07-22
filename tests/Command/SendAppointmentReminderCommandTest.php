<?php

namespace App\Tests\Appointment\Command;

use App\Appointment\Query\Collection\Handler\GetAppointmentsByDateQueryHandler;
use App\Command\SendAppointmentReminderCommand;
use App\DTO\User;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
use App\Service\UserDataProviderInterface;
use App\User\Query\Collection\GetUsersQueryQuery;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class SendAppointmentReminderCommandTest extends TestCase
{
    public function testExecuteWithValidAppointmentSendsEmail(): void
    {
        // Mock appointment
        $appointment = $this->createMock(Appointment::class);
        $appointment->method('getCollaboratorCn')->willReturn('ikhadiri');
        $appointment->method('getVisitDate')->willReturn(new \DateTime('+3 days'));

        // Mock repository
        $repository = $this->createMock(AppointmentRepository::class);
        $repository->method('findByDate')->willReturn([$appointment]);

        // Mock user
        $user = new User('kakashi hatake', 'ikhadiri@sqli.com', 'ikhadiri');

        // Mock query handler
        $queryHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);
        $queryHandler->method('handle')->with($this->isInstanceOf(GetUsersQueryQuery::class))->willReturn([$user]);

        // Mock mailer
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects($this->once())->method('send')->with($this->isInstanceOf(Email::class));

        // Mock user provider (not used directly here)
        $userProvider = $this->createMock(UserDataProviderInterface::class);

        // Build command
        $command = new SendAppointmentReminderCommand($repository, $mailer, $queryHandler);
        $commandTester = new CommandTester($command);

        // Execute
        $commandTester->execute([
            '--interval' => '3d',
        ]);

        // Assert output
        $this->assertStringContainsString('Envoyé 1 rappel(s)', $commandTester->getDisplay());
    }

    public function testExecuteWithNoAppointmentsOutputsMessage(): void
    {
        $repository = $this->createMock(AppointmentRepository::class);
        $repository->method('findByDate')->willReturn([]);

        $userProvider = $this->createMock(UserDataProviderInterface::class);
        $mailer = $this->createMock(MailerInterface::class);
        $queryHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);

        $command = new SendAppointmentReminderCommand($repository, $mailer, $queryHandler);
        $tester = new CommandTester($command);

        $tester->execute(['--interval' => '3d']);

        $this->assertStringContainsString('Aucun rendez-vous', $tester->getDisplay());
    }

    public function testExecuteSkipsWhenUserNotFound(): void
    {
        $appointment = $this->createMock(Appointment::class);
        $appointment->method('getCollaboratorCn')->willReturn('missingUser');
        $appointment->method('getVisitDate')->willReturn(new \DateTime('+3 days'));

        $repository = $this->createMock(AppointmentRepository::class);
        $repository->method('findByDate')->willReturn([$appointment]);

        $queryHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);
        $queryHandler->method('handle')->willReturn([]); // no users returned

        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects($this->never())->method('send');

        $userProvider = $this->createMock(UserDataProviderInterface::class);

        $command = new SendAppointmentReminderCommand($repository, $mailer, $queryHandler);
        $tester = new CommandTester($command);

        $tester->execute(['--interval' => '3d']);

        $this->assertStringContainsString('Utilisateur non trouvé pour CN', $tester->getDisplay());
    }

    public function testExecuteWithInvalidIntervalReturnsInvalid(): void
    {
        $repository = $this->createMock(AppointmentRepository::class);
        $userProvider = $this->createMock(UserDataProviderInterface::class);
        $mailer = $this->createMock(MailerInterface::class);
        $queryHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);

        $command = new SendAppointmentReminderCommand($repository, $mailer, $queryHandler);
        $tester = new CommandTester($command);

        $exitCode = $tester->execute(['--interval' => 'xyz']);

        $this->assertSame(Command::INVALID, $exitCode);
        $this->assertStringContainsString('Format d’intervalle invalide', $tester->getDisplay());
    }
}
