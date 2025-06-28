<?php

namespace App\Command;

use App\Service\AppointmentService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class GenerateLinkCommand extends Command
{
    protected static $defaultName = 'app:generate-link';
    private AppointmentService $appointmentService;

    public function __construct(AppointmentService $appointmentService)
    {
        parent::__construct();
        $this->appointmentService = $appointmentService;
    }

    protected function configure(): void
    {
        $this->setDescription('Generate a test confirmation link.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $link = $this->appointmentService->generateConfirmationLink(1); // utilise un ID réel
        $output->writeln("Test Link: $link");

        return Command::SUCCESS;
    }
}