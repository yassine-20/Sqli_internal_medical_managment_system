<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\CreateAppointmentAttachmentCommand;
use App\Entity\Appointment;
use App\Entity\AppointmentAttachment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CreateAppointmentAttachmentCommandHandler implements CreateAppointmentAttachmentHandlerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly string $uploadDir,
    ) {}

    public function __invoke(CreateAppointmentAttachmentCommand $command): void
    {
        $appointment = $this->em->getRepository(Appointment::class)->find($command->appointmentId);

        if (!$appointment) {
            throw new NotFoundHttpException('Appointment not found');
        }

        /** @var UploadedFile $file */
        $file = $command->file;

        $uniqueFilename = uniqid().'.'.$file->guessExtension();
        $file->move($this->uploadDir, $uniqueFilename);

        $attachment = new AppointmentAttachment();
        $attachment->setLabel($command->label);
        $attachment->setFilename($uniqueFilename);
        $attachment->setOriginalName($file->getClientOriginalName());
        $attachment->setAppointment($appointment);

        $this->em->persist($attachment);
        $this->em->flush();
    }
}
