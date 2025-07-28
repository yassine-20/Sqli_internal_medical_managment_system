<?php

namespace App\Controller;

use App\Appointment\Query\Collection\GetAppointmentsWithinPeriodQuery;
use App\Appointment\Query\Collection\Handler\GetAppointmentsByDateQueryHandler;
use App\Repository\AppointmentRepository;
use App\Entity\Appointment;
use App\DTO\DashboardAppointmentDTO;
use App\Service\LdapUserHelper;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    public function __construct(
        private AppointmentRepository $appointmentRepository,
        private GetAppointmentsByDateQueryHandler $appointmentsHandler,
    ) {
    }

    #[Route('/', name: 'app.home')]
    public function index(): Response
    {
        $todayAppointmentsCount = $this->appointmentRepository->findTodayAppointmentsCount();
        $currentAppointment = $this->appointmentRepository->findCurrentAppointment();
        $weekAppointments = $this->appointmentRepository->findCurrentWeekAppointments();
        $upcomingAppointmentsCount = $this->appointmentRepository->findUpcomingAppointmentsCount();

        $currentYear = new \DateTime();
        $startOfYear = (clone $currentYear)->setDate($currentYear->format('Y'), 1, 1)->setTime(0, 0, 0);
        $endOfYear = (clone $currentYear)->setDate($currentYear->format('Y'), 12, 31)->setTime(23, 59, 59);

        $query = new GetAppointmentsWithinPeriodQuery($startOfYear, $endOfYear);
        $appointments = $this->appointmentsHandler->handleAppointmentsWithPeriodicQuery($query);

        return $this->render('dashboard/index.html.twig', [
            'todayAppointmentsCount' => $todayAppointmentsCount,
            'currentAppointment' => $currentAppointment,
            'weekAppointments' => $weekAppointments,
            'upcomingAppointmentsCount' => $upcomingAppointmentsCount,
            'appointments' => $appointments,
        ]);
    }
}
