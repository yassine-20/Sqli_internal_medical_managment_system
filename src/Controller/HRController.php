<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_HR')]
class HRController extends AbstractController
{
    #[Route('/hr', name: 'hr_index')]
    public function index(AppointmentRepository $appointmentRepository): Response
    {
        $appointments = $appointmentRepository->findCurrentWeekAppointments();

        return $this->render('hr/calendar/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/hr/calendar', name: 'hr_calendar')]
    public function calendar(AppointmentRepository $appointmentRepository): Response
    {
        $appointments = $appointmentRepository->findAllOrderedByDate();

        return $this->render('hr/calendar/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }
}
