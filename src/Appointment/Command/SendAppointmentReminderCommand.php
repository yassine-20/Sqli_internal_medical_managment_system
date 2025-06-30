<?php

// src/Appointment/Command/SendAppointmentReminderCommand.php

namespace App\Appointment\Command;

use App\DTO\User as UserDto;
use App\Repository\AppointmentRepository;
use App\Service\UserDataProviderInterface;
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
        private UserDataProviderInterface $userProvider,
        private MailerInterface $mailer,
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

        $appointments = $this->repository->findByScheduledAt($target);
        if (empty($appointments)) {
            $output->writeln("<info>Aucun rendez-vous dans +{$opt}.</info>");

            return Command::SUCCESS;
        }

        $sent = 0;
        foreach ($appointments as $appt) {
            // récupérer le CN du collaborateur
            $collabCn = $appt->getCollaboratorCn();

            // charger la DTO User
            /** @var UserDto $user */
            $user = $this->userProvider->getUserByIdentifier($collabCn);

            $emailAddr = $user->mail ?? $user->identifier;
            $displayName = $user->displayName ?? $user->identifier;
            $when = $appt->getVisitDate()->format('Y-m-d H:i');

            $email = (new Email())
                ->from('no-reply@yourcompany.com')
                ->to($emailAddr)
                ->subject("Rappel : rendez-vous le {$when}")
                ->text(<<<EOT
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

        return Command::SUCCESS;
    }
}
