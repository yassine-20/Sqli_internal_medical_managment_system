<?php

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    private AppointmentRepository $appointmentRepository;

    public function __construct(AppointmentRepository $appointmentRepository)
    {
        $this->appointmentRepository = $appointmentRepository;
    }

    #[Route('/', name: 'app.home')]
    public function index(Security $security): Response
    {

        $user = $security->getUser();
        $roles = $user?->getRoles() ?? [];

        $todayAppointmentsCount = $this->appointmentRepository->findTodayAppointmentsCount();

        $currentAppointment = $this->appointmentRepository->findCurrentAppointment();

        $weekAppointments = $this->appointmentRepository->findCurrentWeekAppointments();

        $upcomingAppointmentsCount = $this->appointmentRepository->findUpcomingAppointmentsCount();

        return $this->render('dashboard/index.html.twig', [
            'todayAppointmentsCount' => $todayAppointmentsCount,
            'currentAppointment' => $currentAppointment,
            'weekAppointments' => $weekAppointments,
            'upcomingAppointmentsCount' => $upcomingAppointmentsCount,
            'userRoles' => $roles,
        ]);
    }
}
