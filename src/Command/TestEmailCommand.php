<?php

namespace App\Command;

use App\Entity\Invitation;
use App\Enum\RecipientType;
use App\Service\SendConfirmationEmail;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:test-email',
    description: 'Send a test confirmation email',
)]
class TestEmailCommand extends Command
{
    public function __construct(
        private SendConfirmationEmail $emailService,
        private EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        //simulation de creation d'un invitation par le RH
        $invite = new Invitation();
        $invite->setCollaboratorId(1)
                ->setDoctorId(1)
                ->setCollabEmail('collab@sqli.com')
                ->setDocEmail('doctor@sqli.com');

        $this->em->persist($invite);
        $this->em->flush();

        // should pass invite
        $this->emailService->sendInvitationConfirmation($invite , RecipientType::COLLABORATOR);


        $output->writeln('email sent!');
        return Command::SUCCESS;
    }
}
