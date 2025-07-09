<?php

namespace App\Command;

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
        private Mailer $mailer,
        private string $emails,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Envoie le rapport quotidien des rendez-vous confirmés aux RHs (00:00 - 23:59).');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln("Emails configurés : {$this->emails}");

        $todayStart = new \DateTimeImmutable('today 00:00:00');
        $todayEnd = new \DateTimeImmutable('today 23:59:59');

        $appointments = $this->appointmentRepository->findConfirmedBetween($todayStart, $todayEnd);

        if (empty($appointments)) {
            $output->writeln('<info> Aucun rendez-vous confirmé aujourd’hui. Aucun email envoyé.</info>');

            return Command::SUCCESS;
        }

        $to = array_filter(array_map('trim', explode(',', $this->emails)));

        if (empty($to)) {
            $output->writeln('<error> Aucun destinataire défini dans DAILY_RDV_RECIPIENTS</error>');

            return Command::FAILURE;
        }

        $data = [
            'appointments' => $appointments,
            'date' => (new \DateTimeImmutable())->format('d/m/Y'),
        ];

        $this->mailer->send(
            'noreply@sqli.com',
            $to,
            "Rapport des rendez-vous confirmés – {$data['date']}",
            'emails/daily_appointments_report.html.twig',
            $data
        );

        $output->writeln('<info>Email envoyé à : '.implode(', ', $to).'</info>');

        return Command::SUCCESS;
    }
}
