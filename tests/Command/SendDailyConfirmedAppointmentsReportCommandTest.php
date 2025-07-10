<?php

namespace App\Tests\Command;

use App\Command\SendDailyConfirmedAppointmentsReportCommand;
use App\Entity\Appointment;
use App\User\View\UserView;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;
use App\Mailer\Mailer;
use App\Repository\AppointmentRepository;
use App\User\Query\Collection\GetDoctorsQueryQuery;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use App\User\Query\Collection\GetUsersQueryQuery;
use App\DTO\User ;
use App\DTO\Doctor ;


class SendDailyConfirmedAppointmentsReportCommandTest extends TestCase
{
    private  $appointmentRepository;
    private  $queryHandler;
    private  $mailer;
    private string $recipients = 'rh1@example.com, rh2@example.com';
    private string $noreply = 'noreply@example.com';

    protected function setUp(): void
    {   
         /** @var \App\Repository\AppointmentRepository&\PHPUnit\Framework\MockObject\MockObject */
        $this->appointmentRepository = $this->createMock(AppointmentRepository::class);

        /** @var \App\Mailer\Mailer&\PHPUnit\Framework\MockObject\MockObject */
        $this->mailer = $this->createMock(Mailer::class);
        
        /** @var \App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler&\PHPUnit\Framework\MockObject\MockObject */
        $this->queryHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);

    }

    public function testNoAppointmentsFound(): void
    {
        $this->appointmentRepository->method('findConfirmedBetween')->willReturn([]);
        $this->mailer->expects($this->never())->method('send');

        $command = new SendDailyConfirmedAppointmentsReportCommand(
            $this->appointmentRepository,
            $this->queryHandler,
            $this->mailer,
            $this->recipients,
            $this->noreply
        );

        $tester = new CommandTester($command);
        $exitCode = $tester->execute([]);

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('Aucun rendez-vous confirmé', $tester->getDisplay());
    }

    public function testNoRecipientsConfigured(): void
    {
        $this->appointmentRepository->method('findConfirmedBetween')->willReturn([new Appointment()]);
        $command = new SendDailyConfirmedAppointmentsReportCommand(
            $this->appointmentRepository,
            $this->queryHandler,
            $this->mailer,
            '', // no recipients
            $this->noreply
        );

        $tester = new CommandTester($command);
        $exitCode = $tester->execute([]);

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('Aucun destinataire défini', $tester->getDisplay());
    }

    public function testEmailIsSentWithValidData(): void
    {
        $appointment = $this->createMock(Appointment::class);
        $appointment->method('getCollaboratorCn')->willReturn('user123');
        $appointment->method('getDoctor')->willReturn('doc456');

        $this->appointmentRepository->method('findConfirmedBetween')->willReturn([$appointment]);

        $userView = new User();
        $userView->cn = 'ikhadiri';
        $userView->displayName = 'Kakashi Hatake';
        $userView->mail = 'Kakashi Hatake';

        $doctorView = new User();
        $doctorView->cn = 'ytbibi';
        $doctorView->displayName = 'Yassine TBIBI';

        $this->queryHandler->method('handle')
            ->willReturnMap([
                [new GetUsersQueryQuery(), [$userView]],
                [new GetDoctorsQueryQuery(), [$doctorView]],
            ]);

        $this->mailer->expects($this->once())->method('send')
            ->with(
                $this->noreply,
                ['rh1@example.com', 'rh2@example.com'],
                $this->stringContains('Rapport des rendez-vous confirmés'),
                'emails/daily_appointments_report.html.twig',
                $this->arrayHasKey('appointments')
            );

        $command = new SendDailyConfirmedAppointmentsReportCommand(
            $this->appointmentRepository,
            $this->queryHandler,
            $this->mailer,
            $this->recipients,
            $this->noreply
        );

        $tester = new CommandTester($command);
        $exitCode = $tester->execute([]);

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('Email envoyé à', $tester->getDisplay());
    }
}
