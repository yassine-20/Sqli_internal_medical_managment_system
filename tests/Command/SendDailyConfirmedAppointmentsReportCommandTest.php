<?php

namespace App\Tests\Command;

use App\Command\SendDailyConfirmedAppointmentsReportCommand;
use App\Entity\Appointment;
use App\DTO\User;
use App\Mailer\Mailer;
use App\Repository\AppointmentRepository;
use App\User\Query\Collection\GetDoctorsQuery;
use App\User\Query\Collection\GetUsersQuery;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use App\User\View\UserView;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;

class SendDailyConfirmedAppointmentsReportCommandTest extends TestCase
{
    private $appointmentRepository;
    private $queryHandler;
    private $mailer;
    private array $recipients;
    private string $noreply;

    protected function setUp(): void
    {
        /** @var \App\Repository\AppointmentRepository&\PHPUnit\Framework\MockObject\MockObject */
        $this->appointmentRepository = $this->createMock(AppointmentRepository::class);

        /** @var \App\Mailer\Mailer&\PHPUnit\Framework\MockObject\MockObject */
        $this->mailer = $this->createMock(Mailer::class);

        /** @var \App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler&\PHPUnit\Framework\MockObject\MockObject */
        $this->queryHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);

        $this->recipients = ['hr1@example.com', 'hr2@example.com'];
        $this->noreply = 'noreply@example.com';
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
        $this->mailer->expects($this->never())->method('send');

        $command = new SendDailyConfirmedAppointmentsReportCommand(
            $this->appointmentRepository,
            $this->queryHandler,
            $this->mailer,
            [], // empty recipients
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

        $user = new User('John Doe', 'john@example.com', 'user123');
        $doctor = new User('Dr. Smith', 'smith@example.com', 'doc456');

        $this->queryHandler->method('handle')->willReturnCallback(function ($query) use ($user, $doctor) {
            if ($query instanceof GetUsersQuery) {
                return [$user];
            } elseif ($query instanceof GetDoctorsQuery) {
                return [$doctor];
            }

            return []; // fallback for unexpected query
        });

        $this->mailer->expects($this->once())->method('send')
            ->with(
                $this->noreply,
                $this->recipients,
                $this->stringContains('Rapport des rendez-vous confirmés'),
                'emails/daily_appointments_report.html.twig',
                $this->callback(fn($data) => isset($data['appointments']) && isset($data['date']))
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
        $this->assertStringContainsString('Email envoyé à : hr1@example.com, hr2@example.com', $tester->getDisplay());
    }
}
