<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AsCommand(
    name: 'app:logs:archive',
    description: 'Archive and compress old logs, move them outside the project, and send weekly notification email.',
)]
class ArchiveLogsCommand extends Command
{
    private ?MailerInterface $mailer;

    public function __construct(?MailerInterface $mailer = null)
    {
        parent::__construct();
        $this->mailer = $mailer;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $logDir = __DIR__.'/../../var/log';
        $externalArchiveDir = '/mnt/logs_archive/'.date('Y-m');

        if (!is_dir($externalArchiveDir)) {
            mkdir($externalArchiveDir, 0777, true);
        }

        $finder = new Finder();
        $finder->files()
            ->in($logDir)
            ->name('prod-*.log')
            ->date('<= now -7 days');

        $archivedFiles = [];
        foreach ($finder as $file) {
            $filePath = $file->getRealPath();
            $fileName = $file->getFilename();
            $gzFile = $externalArchiveDir.'/'.$fileName.'.gz';

            // Compression
            $logContent = file_get_contents($filePath);
            file_put_contents($gzFile, gzencode($logContent, 9));

            // Suppression de l’original
            unlink($filePath);

            $archivedFiles[] = $gzFile;
            $output->writeln("Archived: $fileName -> $gzFile");
        }

        if (empty($archivedFiles)) {
            $output->writeln('No old logs to archive ✅');

            return Command::SUCCESS;
        }

        // ✅ Envoi d’email seulement le dimanche si Mailer disponible
        if ($this->mailer && 0 == date('w')) {
            $email = (new Email())
                ->from('no-reply@example.com')
                ->to($_ENV['LOGS_NOTIFICATION_EMAIL'] ?? 'admin@example.com')
                ->subject('Archivage des logs Symfony - Semaine '.date('W'))
                ->text(
                    "Les logs de la semaine ont été archivés avec succès.\n".
                    'Chemin des archives : C:\\logs_archive\\'.date('Y-m')."\n\n".
                    "Fichiers archivés :\n".implode("\n", $archivedFiles)
                );

            $this->mailer->send($email);
            $output->writeln('Notification email sent ✅');
        }

        $output->writeln('Archiving complete ✅');

        return Command::SUCCESS;
    }
}
