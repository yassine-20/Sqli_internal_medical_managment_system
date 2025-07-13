<?php

namespace App\Command;

use App\DTO\Invitation as InvitationDTO;
use App\Event\PostInvitationPlacedEvent;
use App\Event\PreInvitationPlacedEvent;
use App\Invitation\Factory\DefaultInvitationPersister;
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
        private DefaultInvitationPersister $persister,
        private EventDispatcherInterface $dispatcher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // simulation de creation d'un invitation par le RH
        $invitationDto = new InvitationDTO();
        $invitationDto->createdAt = new \DateTimeImmutable();
        $invitationDto->toAddress = 'ikhadiri@sqli.com';

        $event = new PreInvitationPlacedEvent($invitationDto);
        $this->dispatcher->dispatch($event);

        // should pass invite
        $this->persister->persist($invitationDto);

        $event = new PostInvitationPlacedEvent($invitationDto);
        $this->dispatcher->dispatch($event);

        $output->writeln('email sent!');

        return Command::SUCCESS;
    }
}
