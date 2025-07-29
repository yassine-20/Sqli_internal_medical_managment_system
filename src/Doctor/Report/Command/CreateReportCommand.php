<?php

namespace App\Doctor\Report\Command;

use App\DTO\Report as ReportDto;
use App\Entity\Appointment;
use App\Entity\Report;
use App\File\Uploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CreateReportCommand implements ReportCommandInterface
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly Uploader $uploader,
    ) {
    }

    public function execute(ReportDto $input): void
    {
        $appointment = $this->em->getRepository(Appointment::class)->find($input->appointmentId);

        if (!$appointment) {
            throw new NotFoundHttpException('Rendez-vous non trouvé.');
        }

        $report = $this->em->getRepository(Report::class)->findOneBy(['appointment' => $appointment]);

        if (!$report) {
            $report = new Report();
            $report->setAppointment($appointment);
        }

        $report->setContent($input->content);

        
        $report->setAttachmentName($input->attachmentName);

        if ($input->attachment) {
            $filename = $this->uploader->upload($input->attachment);
            $report->setAttachment($filename);
        }

        $this->em->persist($report);
        $this->em->flush();
    }
}
