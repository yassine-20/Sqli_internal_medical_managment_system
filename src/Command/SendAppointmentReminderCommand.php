<?php

/**
 * Sends a report containing a list of appointments that are scheduled in an amount of time.
 * This command is called with a cron job and with 3 ptions: +7 days, +3 days and +1 day.
 *
 * @see infra/cron/supervisord-once.conf
 */

declare(strict_types=1);

namespace App\Command;

use App\Appointment\Query\Collection\GetAppointmentsByDateQuery;
use App\Appointment\Query\Collection\Handler\GetAppointmentsByDateQueryHandler;
use App\Mailer\Mailer;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(name: 'app:send-appointment-reminders')]
class SendAppointmentReminderCommand extends Command
{
    public function __construct(
        private Mailer $mailer,
        private GetAppointmentsByDateQueryHandler $getAppointmentsHandler,
        #[Autowire(param: 'app.noreply_email')]
        private string $noReplyEmail,
        #[Autowire(param: 'app.hr.recipients')]
        private array $emails,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Envoyer un email de rappel aux collaborateurs pour leurs rendez-vous à venir.')
            ->addOption(
                'interval',
                null,
                InputOption::VALUE_REQUIRED,
                'Intervalle avant le rendez-vous : 7d (7 jours), 3d (3 jours), 1d (1 day)'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $opts = $input->getOption('interval');
        $appointments = $this->getAppointmentsHandler->handleAppointmentsWithPeriodicQuery(
            new GetAppointmentsByDateQuery($opts),
        );

        if (empty($appointments)) {
            $output->writeln("<info>Aucun rendez-vous dans $opts ".'</info>');

            return Command::SUCCESS;
        }

        $sent = 0;

        foreach ($appointments as $appt) {
            $when = $appt->visitDate->format('Y-m-d H:i');
            $this->mailer->send(
                $this->noReplyEmail,
                $appt->collaborator->mail,
                "Rappel : rendez-vous le {$when}",
                'emails/reminder_email.html.twig', [
                    'displayName' => $appt->collaborator->displayName,
                    'when' => $when,
                    'doctorName' => $appt->doctor->displayName,
                ], $this->emails);
            ++$sent;
        }

        $output->writeln("<info>Envoyé {$sent} rappel(s).</info>");

        return Command::SUCCESS;
    }
}
