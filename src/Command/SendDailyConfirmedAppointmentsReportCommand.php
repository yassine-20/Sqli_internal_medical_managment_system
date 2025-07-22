<?php

namespace App\Command;

use App\Appointment\Query\Collection\GetAppointmentsByDateQuery;
use App\Appointment\Query\Collection\Handler\GetAppointmentsByDateQueryHandler;
use App\Mailer\Mailer;
use App\Repository\AppointmentRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:send-daily-rdv-report')]
class SendDailyConfirmedAppointmentsReportCommand extends Command
{
    public function __construct(
        private AppointmentRepository $appointmentRepository,
        private GetAppointmentsByDateQueryHandler $getAppointmentsHandler,
        private Mailer $mailer,
        private array $emails,
        private string $noReplyEmail,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Envoie le rapport quotidien des rendez-vous confirmés aux RHs (00:00 - 23:59).');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $appointments = $this->getAppointmentsHandler->handleByTime(new GetAppointmentsByDateQuery('today'));

        if (empty($appointments)) {
            $output->writeln('<info>Aucun rendez-vous confirmé aujourd’hui. Aucun email envoyé.</info>');

            return Command::SUCCESS;
        }

        $to = $this->emails;
        if (empty($to)) {
            $output->writeln('<error>Aucun destinataire défini dans DAILY_RDV_RECIPIENTS</error>');

            return Command::FAILURE;
        }
        $data = [];
        foreach ($appointments as $appt) {
            \array_push($data, ['displayName' => $appt->collaborator->displayName, 'date' => $appt->visitDate, 'displayNameDoctor' => $appt->doctor->displayName, 'visitType' => $appt->visitType]);
        }
        $todayDate = (new \DateTime('now'))->format('H:i');
        $this->mailer->send(
            $this->noReplyEmail,
            $to,
            "Rapport des rendez-vous confirmés – {$todayDate}",
            'emails/daily_appointments_report.html.twig',
            ['appointments' => $data, 'date' => $todayDate]
        );

        $output->writeln('<info>Email envoyé à : '.\implode(', ', $to).'</info>');

        return Command::SUCCESS;
    }
}
