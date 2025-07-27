<?php

/**
 * Sends the current day's appointments to the HR team.
 * The report contains all the appointments scheduled for today starting from 00:00 to 23:59:59.
 * This command is called using cron. @see infra/cron/supervisord-once.conf.
 */

declare(strict_types=1);

namespace App\Command;

use App\Appointment\Query\Collection\GetAppointmentsWithinPeriodQuery;
use App\Appointment\Query\Collection\Handler\GetAppointmentsByDateQueryHandler;
use App\Appointment\Query\Collection\Handler\PeriodicAppointmentsCollectionQueryHandlerInterface;
use App\Mailer\Mailer;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(
    description: 'Envoie le rapport quotidien des rendez-vous confirmés aux RHs (00:00 - 23:59).',
    name: 'app:send-daily-rdv-report',
)]
class SendDailyConfirmedAppointmentsReportCommand extends Command
{
    public function __construct(
        #[Autowire(service: GetAppointmentsByDateQueryHandler::class)]
        private PeriodicAppointmentsCollectionQueryHandlerInterface $getAppointmentsHandler,
        private Mailer $mailer,
        #[Autowire(param: 'app.daily_rdv_recipients')]
        private array $emails,
        #[Autowire(param: '%app.noreply_email%')]
        private string $defaultFromAddress,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $appointments = $this->getAppointmentsHandler->handleAppointmentsWithPeriodicQuery(
            new GetAppointmentsWithinPeriodQuery(
                new \DateTime('today midnight'),
                new \DateTime('today 23:59:59'),
            ),
        );

        if (empty($appointments)) {
            $output->writeln('<info>Aucun rendez-vous confirmé aujourd’hui. Aucun email envoyé.</info>');

            return Command::SUCCESS;
        }

        $to = $this->emails;
        if (empty($to)) {
            $output->writeln('<error>Aucun destinataire défini dans DAILY_RDV_RECIPIENTS</error>');

            return Command::FAILURE;
        }

        $todayDate = (new \DateTime('now'))->format('d/m/Y');
        $this->mailer->send(
            $this->defaultFromAddress,
            $to,
            "Rapport des rendez-vous confirmés – pour {$todayDate}",
            'emails/daily_appointments_report.html.twig',
            ['appointments' => $appointments]
        );

        $output->writeln('<info>Email envoyé à : '.\implode(', ', $to).'</info>');

        return Command::SUCCESS;
    }
}
