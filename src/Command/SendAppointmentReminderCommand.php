<?php

// src/Command/SendAppointmentReminderCommand.php

namespace App\Command;

use App\CustomOptionsResolver\ReminderCommandOptions;
use App\Mailer\Mailer;
use App\Repository\AppointmentRepository;
use App\User\Query\Collection\GetUsersQueryQuery;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Twig\Template;

#[AsCommand(name: 'app:send-appointment-reminders')]
class SendAppointmentReminderCommand extends Command
{
    public function __construct(
        private AppointmentRepository $repository,
        private Mailer $mailer,
        private GetSegregatedUsersQueryHandler $queryHandler,
        private string $NOREPLY_EMAIL , 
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
        $opts = new ReminderCommandOptions(['interval' => $input->getOption('interval')]);

        [$amount, $unit] = $opts->getAmountAndUnit();
        $output->writeln("Valid interval: $amount " . ($unit === 'd' ? 'day(s)' : 'hour(s)'));

      
        $spec = 'h' === $unit ? "PT{$amount}H" : "P{$amount}D";
        $target = (new \DateTime())->add(new \DateInterval($spec));

        $appointments = 'd' === $unit
            ? $this->repository->findByDate($target)
            : $this->repository->findByExactTimestamp($target);
        $output->writeln("target : " . $target->format('d/m/y h:i:s') ) ;
        if (empty($appointments)) {
            $output->writeln("<info>Aucun rendez-vous dans + $amount " . ($unit === 'd' ? 'day(s)' : 'hour(s)')."</info>");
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
            
            $this->mailer->send($this->NOREPLY_EMAIL , $emailAddr , "Rappel : rendez-vous le {$when}", 'emails/reminder_email.html.twig' ,['displayName'=>$displayName , 'when'=>$when]) ;
            ++$sent;
        }

        $output->writeln("<info>Envoyé {$sent} rappel(s).</info>");

        return $sent > 0 ? Command::SUCCESS : Command::FAILURE;
    }
}
