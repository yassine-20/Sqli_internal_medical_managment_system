<?php

namespace App\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class SendLogsReportCommand extends Command
{
    private MailerInterface $mailer;

    public function __construct(MailerInterface $mailer)
    {
        parent::__construct('app:logs:send-report'); // ✅ Définit correctement le nom de la commande
        $this->mailer = $mailer;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Envoie un rapport d’archivage des logs')
            ->addArgument('to', InputArgument::REQUIRED, 'Email destinataire')
            ->addArgument('files', InputArgument::OPTIONAL, 'Liste des fichiers archivés séparés par des \\n');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $to = $input->getArgument('to');
        $files = $input->getArgument('files') ?: 'Aucun fichier archivé';

        $email = (new Email())
            ->from('logs@myapp.local')
            ->to($to)
            ->subject('Archivage des logs Symfony')
            ->text("Bonjour,\n\nVoici la liste des fichiers archivés :\n\n$files\n\nDossier des archives : /mnt/logs_archive")
            ->html("<p>Bonjour,</p><p>Voici la liste des fichiers archivés :</p><pre>$files</pre><p>Dossier des archives : /mnt/logs_archive</p>");

        $this->mailer->send($email);

        $output->writeln("Email envoyé à $to ✅");

        return Command::SUCCESS;
    }
}
