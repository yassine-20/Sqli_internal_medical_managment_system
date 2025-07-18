<?php

namespace App\Command;

use App\Mailer\Mailer;
use App\Repository\AppointmentRepository;
use App\User\Query\Collection\GetDoctorsQuery;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use App\User\Query\Collection\GetUsersQuery;

#[AsCommand(name: 'app:send-daily-rdv-report')]
class SendDailyConfirmedAppointmentsReportCommand extends Command
{
    public function __construct(
        private AppointmentRepository $appointmentRepository,
        private GetSegregatedUsersQueryHandler $queryHandler,
        private Mailer $mailer,
        private array $emails,
        private string $NOREPLY_EMAIL
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Envoie le rapport quotidien des rendez-vous confirmés aux RHs (00:00 - 23:59).');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {

        $todayStart = new \DateTimeImmutable('today 00:00:00');
        $todayEnd = new \DateTimeImmutable('today 23:59:59');


        $appointments = $this->appointmentRepository->findConfirmedBetween($todayStart, $todayEnd);
        

        if (empty($appointments)) {
            $output->writeln('<info>Aucun rendez-vous confirmé aujourd’hui. Aucun email envoyé.</info>');
            return Command::SUCCESS;
        }

        $to = $this->emails;
        if (empty($to)) {
            $output->writeln('<error>Aucun destinataire défini dans DAILY_RDV_RECIPIENTS</error>');
            return Command::FAILURE;
        }

        $users = $this->queryHandler->handle(new GetUsersQuery());
        $doctors = $this->queryHandler->handle(new GetDoctorsQuery());

        $userMap = array_reduce($users, function ($carry, $user) {
            if ($user->cn && $user->displayName) {
                $carry[$user->cn] = $user->displayName;
            }
            return $carry;
        }, []);

        $doctorMap = array_reduce($doctors, function ($carry, $doctor) {
            if ($doctor->cn && $doctor->displayName) {
                $carry[$doctor->cn] = $doctor->displayName;
            }
            return $carry;
        }, []);

        $enrichedAppointments = array_map(function ($appt) use ($userMap, $doctorMap) {
            $cn = $appt->getCollaboratorCn();
            $cnDoctor = $appt->getDoctor();

            return [
                'appointment' => $appt,
                'displayName' => $userMap[$cn] ?? $cn,
                'displayNameDoctor' => $doctorMap[$cnDoctor] ?? $cnDoctor,
            ];
        }, $appointments);

        $data = [
            'appointments' => $enrichedAppointments,
            'date' => (new \DateTimeImmutable())->format('d/m/Y'),
        ];

        $this->mailer->send(
            $this->NOREPLY_EMAIL,
            $to,
            "Rapport des rendez-vous confirmés – {$data['date']}",
            'emails/daily_appointments_report.html.twig',
            $data
        );

        $output->writeln('<info>Email envoyé à : ' . implode(', ', $to) . '</info>');

        return Command::SUCCESS;
    }
}
