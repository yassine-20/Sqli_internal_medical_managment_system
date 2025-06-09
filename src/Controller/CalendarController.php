<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class CalendarController extends AbstractController
{
    #[Route('/calendar', name: 'app_calendar')]
    public function index(): Response
    {
        return $this->render('calendar/index.html.twig', [
            'title' => 'Calendar',
        ]);
    }

    #[Route('/calendar/events', name: 'app_calendar_events', methods: ['GET'])]
    public function getEvents(): JsonResponse
    {
        // Sample events - replace with your database logic
        $events = [
            [
                'title' => 'All Day Event',
                'start' => date('Y-m-01'),
                'backgroundColor' => '#f56954',
                'borderColor' => '#f56954',
                'allDay' => true
            ],
            [
                'title' => 'Long Event',
                'start' => date('Y-m-d', strtotime('-5 days')),
                'end' => date('Y-m-d', strtotime('-2 days')),
                'backgroundColor' => '#f39c12',
                'borderColor' => '#f39c12'
            ],
            [
                'title' => 'Meeting',
                'start' => date('Y-m-d') . 'T10:30:00',
                'allDay' => false,
                'backgroundColor' => '#0073b7',
                'borderColor' => '#0073b7'
            ],
            [
                'title' => 'Lunch',
                'start' => date('Y-m-d') . 'T12:00:00',
                'end' => date('Y-m-d') . 'T14:00:00',
                'allDay' => false,
                'backgroundColor' => '#00c0ef',
                'borderColor' => '#00c0ef'
            ]
        ];

        return new JsonResponse($events);
    }

    #[Route('/calendar/events', name: 'app_calendar_add_event', methods: ['POST'])]
    public function addEvent(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Here you would typically save to database
        // Example validation and saving logic:
        /*
        $event = new Event();
        $event->setTitle($data['title']);
        $event->setStart(new \DateTime($data['start']));
        if (isset($data['end'])) {
            $event->setEnd(new \DateTime($data['end']));
        }
        $event->setBackgroundColor($data['backgroundColor'] ?? '#3c8dbc');

        $entityManager = $this->getDoctrine()->getManager();
        $entityManager->persist($event);
        $entityManager->flush();
        */

        return new JsonResponse(['status' => 'success', 'message' => 'Event added successfully']);
    }

    #[Route('/calendar/events/{id}', name: 'app_calendar_update_event', methods: ['PUT'])]
    public function updateEvent(Request $request, int $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Here you would update the event in database
        // Find event by ID and update properties

        return new JsonResponse(['status' => 'success', 'message' => 'Event updated successfully']);
    }

    #[Route('/calendar/events/{id}', name: 'app_calendar_delete_event', methods: ['DELETE'])]
    public function deleteEvent(int $id): JsonResponse
    {
        // Here you would delete the event from database

        return new JsonResponse(['status' => 'success', 'message' => 'Event deleted successfully']);
    }
}