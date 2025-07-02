<?php

// src/Appointment/Command/SendAppointmentReminderCommand.php

namespace App\Appointment\Command;

use App\Repository\AppointmentRepository;
use App\User\Query\Collection\GetUsersQueryQuery;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class SendAppointmentReminderCommand extends Command
{
    public function __construct(
        private AppointmentRepository $repository,
        private MailerInterface $mailer,
        private GetSegregatedUsersQueryHandler $queryHandler,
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
        $opt = $input->getOption('interval');
        if (!preg_match('/^(\d+)([dh])$/', $opt, $m)) {
            $output->writeln('<error>Format d’intervalle invalide. Utilisez 7d, 3d ou 6h.</error>');

            return Command::INVALID;
        }

        [, $value, $unit] = $m;
        $spec = 'h' === $unit ? "PT{$value}H" : "P{$value}D";
        $target = (new \DateTime())->add(new \DateInterval($spec));

        $appointments = 'd' === $unit
            ? $this->repository->findByDate($target)
            : $this->repository->findByExactTimestamp($target);

        if (empty($appointments)) {
            $output->writeln("<info>Aucun rendez-vous dans +{$opt}.</info>");

            return Command::SUCCESS;
        }

        $users = $this->queryHandler->handle(new GetUsersQueryQuery());
        $sent = 0;

        foreach ($appointments as $appt) {
            $collabCn = $appt->getCollaboratorCn();
            $selectedUser = null;

            foreach ($users as $user) {
                if (null !== $user->cn && null !== $collabCn && $user->cn === $collabCn) {
                    $selectedUser = $user;
                    break;
                }
            }

            if (!$selectedUser) {
                $output->writeln("<error>Utilisateur non trouvé pour CN : {$collabCn}</error>");
                continue;
            }

            $emailAddr = $selectedUser->mail;
            $displayName = $selectedUser->displayName;
            $when = $appt->getVisitDate()->format('Y-m-d H:i');

            $email = (new Email())
                ->from('no-reply@yourcompany.com')
                ->to($emailAddr)
                ->subject("Rappel : rendez-vous le {$when}")
                ->text(
                    <<<EOT
Bonjour {$displayName},

Ceci est un rappel pour votre rendez-vous programmé le {$when}.

Cordialement,
Votre Société
EOT
                );

            $this->mailer->send($email);
            ++$sent;
        }

        $output->writeln("<info>Envoyé {$sent} rappel(s).</info>");

        return $sent > 0 ? Command::SUCCESS : Command::FAILURE;
    }
}
