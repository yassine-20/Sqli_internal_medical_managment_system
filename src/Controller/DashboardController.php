<?php

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    private AppointmentRepository $appointmentRepository;

    public function __construct(AppointmentRepository $appointmentRepository)
    {
        $this->appointmentRepository = $appointmentRepository;
    }

    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        $todayAppointmentsCount = $this->appointmentRepository->findTodayAppointmentsCount();

        $currentAppointment = $this->appointmentRepository->findCurrentAppointment();

        $weekAppointments = $this->appointmentRepository->findCurrentWeekAppointments();

        $upcomingAppointmentsCount = $this->appointmentRepository->findUpcomingAppointmentsCount();

        return $this->render('dashboard/index.html.twig', [
            'todayAppointmentsCount' => $todayAppointmentsCount,
            'currentAppointment' => $currentAppointment,
            'weekAppointments' => $weekAppointments,
            'upcomingAppointmentsCount' => $upcomingAppointmentsCount,
        ]);
    }
}
