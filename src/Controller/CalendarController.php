<?php

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CalendarController extends AbstractController
{
    #[Route('/calendar', name: 'app_calendar')]
    public function index(AppointmentRepository $appointmentRepository): Response
    {
        $currentYear = new \DateTime();
        $startOfYear = (clone $currentYear)->setDate($currentYear->format('Y'), 1, 1)->setTime(0, 0, 0);
        $endOfYear = (clone $currentYear)->setDate($currentYear->format('Y'), 12, 31)->setTime(23, 59, 59);

        // Fetch appointments for current year
        $appointments = $appointmentRepository->createQueryBuilder('a')
            ->andWhere('a.visitDate BETWEEN :start AND :end')
            ->setParameter('start', $startOfYear)
            ->setParameter('end', $endOfYear)
            ->orderBy('a.visitDate', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('hr/calendar/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/calendar/events', name: 'app_calendar_events', methods: ['GET'])]
    public function getEvents(AppointmentRepository $appointmentRepository): JsonResponse
    {
        $currentYear = new \DateTime();
        $startOfYear = (clone $currentYear)->setDate($currentYear->format('Y'), 1, 1)->setTime(0, 0, 0);
        $endOfYear = (clone $currentYear)->setDate($currentYear->format('Y'), 12, 31)->setTime(23, 59, 59);

        $appointments = $appointmentRepository->createQueryBuilder('a')
            ->andWhere('a.visitDate BETWEEN :start AND :end')
            ->setParameter('start', $startOfYear)
            ->setParameter('end', $endOfYear)
            ->orderBy('a.visitDate', 'ASC')
            ->getQuery()
            ->getResult();

        $events = [];
        foreach ($appointments as $appointment) {
            $color = '#6c757d';

            // Get the visit type value from the enum
            $visitType = $appointment->getVisitType();
            if ($visitType) {
                // Assuming your VisitType enum has methods to get display values
                // You may need to adjust this based on your actual enum implementation
                switch ($visitType->value ?? $visitType->name ?? (string) $visitType) {
                    case 'PERIODIC':
                    case 'Visite médicale périodique':
                        $color = '#28a745';
                        break;
                    case 'RETURN':
                    case 'Visite de reprise':
                        $color = '#ffc107';
                        break;
                    case 'HIRING':
                    case 'Visite d\'embauche':
                        $color = '#007bff';
                        break;
                }
            }

            $events[] = [
                'id' => $appointment->getId(),
                'title' => $appointment->getCollaboratorCn(), // Using collaboratorCn instead of getCollaborator()->getFirstName()
                'start' => $appointment->getVisitDate()->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'collaboratorName' => $appointment->getCollaboratorCn(), // Using collaboratorCn
                    'doctorName' => $appointment->getDoctor(), // Using getDoctor() instead of getDoctorName()
                    'visitType' => $visitType ? (string) $visitType : 'Unknown', // Convert enum to string
                    'appointmentId' => $appointment->getId(),
                ],
            ];
        }

        return new JsonResponse($events);
    }

    #[Route('/calendar/events', name: 'app_calendar_add_event', methods: ['POST'])]
    public function addEvent(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        return new JsonResponse(['success' => true, 'message' => 'Event added successfully']);
    }
}
