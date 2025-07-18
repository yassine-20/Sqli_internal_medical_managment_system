<?php

namespace App\Doctor\Report\Query\Handler;

use App\Doctor\Report\Query\GetReportByAppointmentQuery;
use App\Entity\Report;
use Doctrine\ORM\EntityManagerInterface;

class GetReportByAppointmentQueryHandler
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    public function handle(GetReportByAppointmentQuery $query): ?Report
    {
        return $this->em->getRepository(Report::class)
            ->findOneBy(['appointment' => $query->appointmentId]);
    }
}
