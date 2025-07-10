<?php

namespace App\Tests\Command;

use App\Command\SendAppointmentReminderCommand;
use App\CustomOptionsResolver\ReminderCommandOptions;
use App\Mailer\Mailer;
use App\Repository\AppointmentRepository;
use App\User\Query\Collection\GetUsersQueryQuery;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use App\Entity\Appointment;
use App\Entity\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SendAppointmentReminderCommandTest extends TestCase
{
    private $repository;
    private $mailer;
    private $queryHandler;
    private $commandTester;

    protected function setUp(): void
    {
        /** @var \App\Repository\AppointmentRepository&\PHPUnit\Framework\MockObject\MockObject */
        $this->repository = $this->createMock(AppointmentRepository::class);

        /** @var \App\Mailer\Mailer&\PHPUnit\Framework\MockObject\MockObject */
        $this->mailer = $this->createMock(Mailer::class);
        
        /** @var \App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler&\PHPUnit\Framework\MockObject\MockObject */
        $this->queryHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);


        $command = new SendAppointmentReminderCommand(
            $this->repository,
            $this->mailer,
            $this->queryHandler,
            'noreply@test.com'
        );

        $this->commandTester = new CommandTester($command);
    }

    public function testNoAppointmentsFound(): void
    {
        $this->repository->method('findByDate')->willReturn([]);
        $this->queryHandler->expects($this->never())->method('handle');

        $this->commandTester->execute(['--interval' => '3d']);

        $output = $this->commandTester->getDisplay();
        $this->assertStringContainsString('Aucun rendez-vous', $output);
        $this->assertSame(0, $this->commandTester->getStatusCode());
    }

    public function testAppointmentFoundButUserNotMatched(): void
    {
        $appointment = $this->createMock(Appointment::class);
        $appointment->method('getCollaboratorCn')->willReturn('user123');
        $appointment->method('getVisitDate')->willReturn(new \DateTime());

        $this->repository->method('findByDate')->willReturn([$appointment]);
        $this->queryHandler->method('handle')->willReturn([]); // no matching user

        $this->mailer->expects($this->never())->method('send');

        $this->commandTester->execute(['--interval' => '3d']);
        $output = $this->commandTester->getDisplay();
        $this->assertStringContainsString('Utilisateur non trouvé', $output);
        $this->assertSame(1, $this->commandTester->getStatusCode());
    }

    public function testSuccessfulReminderSent(): void
    {
        $cn = 'user123';
        $date = new \DateTime();

        $appointment = $this->createMock(Appointment::class);
        $appointment->method('getCollaboratorCn')->willReturn($cn);
        $appointment->method('getVisitDate')->willReturn($date);

        $user = (object)[
            'cn' => $cn,
            'mail' => 'user@example.com',
            'displayName' => 'User Name',
        ];

        $this->repository->method('findByDate')->willReturn([$appointment]);
        $this->queryHandler->method('handle')->willReturn([$user]);

        $this->mailer
            ->expects($this->once())
            ->method('send')
            ->with(
                'noreply@test.com',
                'user@example.com',
                $this->stringContains('rendez-vous'),
                'emails/reminder_email.html.twig',
                $this->arrayHasKey('when')
            );

        $this->commandTester->execute(['--interval' => '3d']);
        $output = $this->commandTester->getDisplay();

        $this->assertStringContainsString('Envoyé 1 rappel', $output);
        $this->assertSame(0, $this->commandTester->getStatusCode());
    }
}
