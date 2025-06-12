<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HRController extends AbstractController
{
    #[Route('/hr', name: 'hr_index')]
    public function index(AppointmentRepository $appointmentRepository): Response
    {
        $startOfWeek = (new \DateTimeImmutable('monday this week'))->setTime(0, 0);
        $endOfWeek = (new \DateTimeImmutable('sunday this week'))->setTime(23, 59, 59);

        $appointments = $appointmentRepository->createQueryBuilder('a')
            ->where('a.visitDateTime BETWEEN :start AND :end')
            ->setParameter('start', $startOfWeek)
            ->setParameter('end', $endOfWeek)
            ->orderBy('a.visitDateTime', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('hr/calendar/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/hr/calendar', name: 'hr_calendar')]
    public function calendar(AppointmentRepository $appointmentRepository): Response
    {
        $appointments = $appointmentRepository->findAll();

        return $this->render('calendar/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }
}