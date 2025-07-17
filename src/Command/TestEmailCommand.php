<?php

namespace App\Command;

use App\Entity\Invitation;
use App\Invitation\Event\CollaboratorInvitationEvent;
use App\Mapper\InvitationMapper;
use App\Enum\RecipientType;
use App\Invitation\Event\InvitationCreatedEvent;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

#[AsCommand(
    name: 'app:test-email',
    description: 'Send a test confirmation email',
)]
class TestEmailCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private EventDispatcherInterface $dispatcher,
        private InvitationMapper $mapper
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // simulation de creation d'un invitation par le RH
        $invitation = new Invitation();
        $invitation->setCollaboratorId(1)
                ->setDoctorId(1)
                ->setCollabEmail('collab@sqli.com')
                ->setDocEmail('doctor@sqli.com');

        $this->em->persist($invitation);
        $this->em->flush();

        $InvitationDto = $this->mapper->toDTO($invitation);

        // should pass invite
        $event = new CollaboratorInvitationEvent($InvitationDto);
//        dump($event);
        $this->dispatcher->dispatch($event);

        $output->writeln('email sent!');

        return Command::SUCCESS;
    }
}
