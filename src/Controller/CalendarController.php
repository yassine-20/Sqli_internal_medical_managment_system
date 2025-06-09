<?php

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CalendarController extends AbstractController
{
    #[Route('/calendar', name: 'calendar')]
    public function index(AppointmentRepository $repo): Response
    {
        $appointments = $repo->findAll();

        $events = [];
        foreach ($appointments as $app) {
            $events[] = [
                'title' => $app->getDoctorName() . ' - ' . $app->getVisitType(),
                'start' => $app->getVisitDateTime()->format('Y-m-d\TH:i:s'),
                'url' => $this->generateUrl('appointment_show', ['id' => $app->getId()]),
                'color' => match (strtolower($app->getStatus())) {
                    'planifié', 'planned' => 'gray',
                    'en cours', 'in progress' => 'orange',
                    'terminé', 'completed' => 'green',
                    default => 'blue',
                },
            ];
        }

        return $this->render('calendar/index.html.twig', [
            'events' => json_encode($events),
        ]);
    }

}
