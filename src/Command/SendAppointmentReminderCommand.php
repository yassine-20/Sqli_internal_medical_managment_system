<?php

// src/Command/SendAppointmentReminderCommand.php

namespace App\Command;

use App\Appointment\Query\Collection\GetAppointmentsByDateQuery;
use App\Appointment\Query\Collection\Handler\GetAppointmentsByDateQueryHandler;
use App\Mailer\Mailer;
use App\Repository\AppointmentRepository;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:send-appointment-reminders')]
class SendAppointmentReminderCommand extends Command
{
    public function __construct(
        private AppointmentRepository $repository,
        private Mailer $mailer,
        private GetAppointmentsByDateQueryHandler $getAppointmentsHandler,
        private string $noReplyEmail,
        private LoggerInterface $logger,
    ) {
        parent::__construct('app:send-appointment-reminders');
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Envoyer un email de rappel aux collaborateurs pour leurs rendez-vous à venir.')
            ->addOption(
                'interval',
                null,
                InputOption::VALUE_REQUIRED,
                'Intervalle avant le rendez-vous : 7d (7 jours), 3d (3 jours), 6h (6 heures)'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $opts = $input->getOption('interval');
        $appointments = $this->getAppointmentsHandler->handleByTime(new GetAppointmentsByDateQuery($opts));

        if (empty($appointments)) {
            $output->writeln("<info>Aucun rendez-vous dans $opts ".'</info>');

            return Command::SUCCESS;
        }
        $sent = 0;
        foreach ($appointments as $appt) {
            $emailAddr = $appt->collaborator->mail;
            $output->writeln('Sent reminder to '.$emailAddr);
            $displayName = $appt->collaborator->displayName;
            $doctorName = $appt->doctor->displayName;
            $when = $appt->visitDate->format('Y-m-d H:i');
            $this->mailer->send($this->noReplyEmail, $emailAddr, "Rappel : rendez-vous le {$when}", 'emails/reminder_email.html.twig', ['displayName' => $displayName, 'when' => $when, 'doctorName' => $doctorName]);
            ++$sent;
        }

        $output->writeln("<info>Envoyé {$sent} rappel(s).</info>");

        return $sent > 0 ? Command::SUCCESS : Command::FAILURE;
    }
}
