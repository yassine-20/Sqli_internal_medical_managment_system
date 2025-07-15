<?php

namespace App\Controller;

use App\Entity\Appointment;
use App\Enum\VisitType;
use App\Repository\AppointmentRepository;
use App\Service\LdapUserHelper;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CalendarController extends AbstractController
{
    #[Route('/calendar', name: 'app_calendar')]
    public function index(AppointmentRepository $appointmentRepository): Response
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

        return $this->render('hr/calendar/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/calendar/events', name: 'app_calendar_events', methods: ['GET'])]
    public function getEvents(
        AppointmentRepository $appointmentRepository,
        LdapUserHelper $ldapUserHelper,
        Request $request,
    ): JsonResponse {
        $currentYear = new \DateTime();
        $startOfYear = (clone $currentYear)->setDate((int) $currentYear->format('Y'), 1, 1)->setTime(0, 0, 0);
        $endOfYear = (clone $currentYear)->setDate((int) $currentYear->format('Y'), 12, 31)->setTime(23, 59, 59);

        $collaboratorFilter = trim($request->query->get('collaborator', ''));
        $doctorFilter = trim($request->query->get('doctor', ''));
        $typeFilter = trim($request->query->get('type', ''));

        $qb = $appointmentRepository->createQueryBuilder('a')
            ->andWhere('a.visitDate BETWEEN :start AND :end')
            ->setParameter('start', $startOfYear)
            ->setParameter('end', $endOfYear)
            ->orderBy('a.visitDate', 'ASC');

        if ('' !== $typeFilter) {
            $qb->andWhere('a.visitType = :type')
            ->setParameter('type', VisitType::from($typeFilter));
        }

        $appointments = $qb->getQuery()->getResult();

        $events = [];

        /** @var Appointment $appointment */
        foreach ($appointments as $appointment) {
            $visitType = $appointment->getVisitType();
            $visitTypeLabel = $visitType?->label() ?? 'Type inconnu';

            $collaboratorDisplay = $ldapUserHelper->getDisplayName($appointment->getCollaboratorCn());
            $doctorDisplay = $ldapUserHelper->getDisplayName($appointment->getDoctor());

            if ($collaboratorFilter && false === stripos($collaboratorDisplay, $collaboratorFilter)) {
                continue;
            }
            if ($doctorFilter && false === stripos($doctorDisplay, $doctorFilter)) {
                continue;
            }

            $color = match ($visitType) {
                VisitType::Annual => '#007bff',
                VisitType::Spontaneous => '#6c757d',
                VisitType::Hiring => '#28a745',
                VisitType::ProlongedAbsence => '#ffc107',
                VisitType::Maternity => '#fd7e14',
                VisitType::WorkAccident => '#dc3545',
                default => '#6c757d',
            };

            $events[] = [
                'id' => $appointment->getId(),
                'title' => sprintf('%s – %s (%s)', $collaboratorDisplay, $doctorDisplay, $visitTypeLabel),
                'start' => $appointment->getVisitDate()->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'collaboratorName' => $collaboratorDisplay,
                    'doctorName' => $doctorDisplay,
                    'visitType' => $visitTypeLabel,
                    'appointmentId' => $appointment->getId(),
                ],
            ];
        }

        return new JsonResponse($events);
    }
}
