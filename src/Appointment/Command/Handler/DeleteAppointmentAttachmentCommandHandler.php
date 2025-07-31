<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\DeleteAppointmentAttachmentCommand;
use App\Entity\AppointmentAttachment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DeleteAppointmentAttachmentCommandHandler implements DeleteAppointmentAttachmentHandlerInterface
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function __invoke(DeleteAppointmentAttachmentCommand $command): void
    {
        $attachment = $this->em->getRepository(AppointmentAttachment::class)->find($command->attachmentId);

        if (!$attachment) {
            throw new NotFoundHttpException('Attachment not found');
        }

        // Supprimer le fichier physique cote serveur dossier 
        $filePath = __DIR__ . '/../../../public/uploads/appointments/' . $attachment->getFilename();
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Supprimer en base de données
        $this->em->remove($attachment);
        $this->em->flush();
    }
}
