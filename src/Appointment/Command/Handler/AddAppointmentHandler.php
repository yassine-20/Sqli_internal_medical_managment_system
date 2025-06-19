<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\AddAppointmentCommand;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
readonly class AddAppointmentHandler
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(AddAppointmentCommand $command): void
    {
        $this->em->persist($command->appointment);
        $this->em->flush();
    }
}
